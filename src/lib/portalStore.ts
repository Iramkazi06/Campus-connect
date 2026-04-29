type Role = "student" | "admin";
type ItemStatus = "Open" | "Matched" | "Returned";
type ClaimStatus = "Pending" | "Approved" | "Rejected";

export type PortalUser = {
  id: string;
  name: string;
  email: string;
  passwordHash: string;
  role: Role;
  status: "active" | "disabled";
  createdAt: string;
};

export type Category = { id: string; name: string };

export type LostItem = {
  id: string;
  userId: string;
  itemName: string;
  categoryId: string;
  date: string; // YYYY-MM-DD
  location: string;
  description: string;
  imageDataUrl?: string;
  status: ItemStatus;
  createdAt: string;
};

export type FoundItem = Omit<LostItem, "status"> & { status: ItemStatus };

export type Claim = {
  id: string;
  userId: string;
  itemType: "lost" | "found";
  itemId: string;
  proofDetails: string;
  status: ClaimStatus;
  decidedBy?: string;
  createdAt: string;
  decidedAt?: string;
};

export type Notification = {
  id: string;
  userId?: string; // undefined = broadcast
  message: string;
  createdAt: string;
  isRead: boolean;
};

export type AdminLog = {
  id: string;
  adminId: string;
  action: string;
  details: string;
  createdAt: string;
};

type PortalDb = {
  users: PortalUser[];
  categories: Category[];
  lostItems: LostItem[];
  foundItems: FoundItem[];
  claims: Claim[];
  notifications: Notification[];
  adminLogs: AdminLog[];
  currentUserId?: string;
};

const LS_KEY = "lf_portal_db_v1";
let cachedDb: PortalDb | null = null;
const isClient = typeof window !== "undefined";

function getLocalStorageSafe(): Storage | null {
  try {
    const ls = (globalThis as any)?.localStorage as Storage | undefined;
    return ls ?? null;
  } catch {
    return null;
  }
}

function isBrowserEnv() {
  // In SSR/hydration situations, localStorage can be unavailable at module init time.
  // We treat "browser" as "window exists" and then use localStorage only when accessible.
  return isClient;
}

export function portalSubscribe(cb: () => void) {
  if (!isBrowserEnv()) return () => {};
  const handler = () => cb();
  window.addEventListener("lf_portal_change", handler);
  window.addEventListener("storage", handler);
  return () => {
    window.removeEventListener("lf_portal_change", handler);
    window.removeEventListener("storage", handler);
  };
}

export function portalSnapshotVersion(): string {
  const ls = getLocalStorageSafe();
  if (!ls) return JSON.stringify(cachedDb ?? emptyDb());
  return ls.getItem(LS_KEY) ?? "";
}

function nowIso() {
  return new Date().toISOString();
}

function uid(prefix: string) {
  return `${prefix}_${Math.random().toString(16).slice(2)}_${Date.now().toString(16)}`;
}

async function sha256Hex(input: string): Promise<string> {
  if (!isBrowserEnv()) throw new Error("Auth is only available in the browser.");
  if (!crypto?.subtle) throw new Error("Secure hashing is not available in this browser.");
  const data = new TextEncoder().encode(input);
  const hashBuffer = await crypto.subtle.digest("SHA-256", data);
  const bytes = Array.from(new Uint8Array(hashBuffer));
  return bytes.map((b) => b.toString(16).padStart(2, "0")).join("");
}

function emptyDb(): PortalDb {
  return {
    users: [],
    categories: [],
    lostItems: [],
    foundItems: [],
    claims: [],
    notifications: [],
    adminLogs: [],
    currentUserId: undefined,
  };
}

function loadDbFresh(): PortalDb {
  if (!isBrowserEnv()) return emptyDb();
  const ls = getLocalStorageSafe();
  if (!ls) return cachedDb ?? emptyDb();
  const raw = ls.getItem(LS_KEY);
  if (!raw) return emptyDb();
  try {
    return JSON.parse(raw) as PortalDb;
  } catch {
    ls.removeItem(LS_KEY);
    return emptyDb();
  }
}

function loadDb(): PortalDb {
  if (cachedDb) return cachedDb;
  cachedDb = loadDbFresh();
  return cachedDb;
}

function saveDb(db: PortalDb) {
  cachedDb = db;
  if (!isBrowserEnv()) return;
  const ls = getLocalStorageSafe();
  if (ls) {
    ls.setItem(LS_KEY, JSON.stringify(db));
  }
  window.dispatchEvent(new Event("lf_portal_change"));
}

export function refreshDbFromStorage() {
  if (!isBrowserEnv()) return;
  cachedDb = loadDbFresh();
  window.dispatchEvent(new Event("lf_portal_change"));
}

export function ensureSeed() {
  const db = loadDb();
  if (db.categories.length > 0 || db.users.length > 0) return;

  const categories: Category[] = [
    { id: uid("cat"), name: "Electronics" },
    { id: uid("cat"), name: "Documents" },
    { id: uid("cat"), name: "Bags" },
    { id: uid("cat"), name: "Accessories" },
    { id: uid("cat"), name: "Books" },
    { id: uid("cat"), name: "Clothing" },
  ];

  // Passwords (demo):
  // admin@campus.local / Admin@123
  // asha@student.local / Student@123
  // ravi@student.local / Student@123
  const createdAt = nowIso();

  const seedDb: PortalDb = {
    ...db,
    categories,
    users: [
      {
        id: uid("usr"),
        name: "Admin",
        email: "admin@campus.local",
        passwordHash: "__to_be_set__",
        role: "admin",
        status: "active",
        createdAt,
      },
      {
        id: uid("usr"),
        name: "Asha Student",
        email: "asha@student.local",
        passwordHash: "__to_be_set__",
        role: "student",
        status: "active",
        createdAt,
      },
      {
        id: uid("usr"),
        name: "Ravi Student",
        email: "ravi@student.local",
        passwordHash: "__to_be_set__",
        role: "student",
        status: "active",
        createdAt,
      },
    ],
    notifications: [
      { id: uid("ntf"), message: "Welcome to Lost & Found Campus Portal!", createdAt, isRead: false },
    ],
  };

  saveDb(seedDb);
}

export async function seedPasswords() {
  // Called from UI once to fill hashes for seeded users (keeps ensureSeed sync).
  const db = loadDb();
  const admin = db.users.find((u) => u.email === "admin@campus.local");
  if (admin?.passwordHash && admin.passwordHash !== "__to_be_set__") return;

  const adminHash = await sha256Hex("Admin@123");
  const studentHash = await sha256Hex("Student@123");

  for (const u of db.users) {
    if (u.email === "admin@campus.local") u.passwordHash = adminHash;
    if (u.email === "asha@student.local") u.passwordHash = studentHash;
    if (u.email === "ravi@student.local") u.passwordHash = studentHash;
  }
  saveDb(db);
}

export function getCurrentUser(): PortalUser | undefined {
  const db = loadDb();
  return db.users.find((u) => u.id === db.currentUserId);
}

export async function registerUser(input: { name: string; email: string; password: string }) {
  const name = input.name.trim();
  const email = input.email.trim().toLowerCase();
  const password = input.password;
  if (!name || !email || !password) throw new Error("All fields are required.");
  if (!email.includes("@")) throw new Error("Enter a valid email.");
  if (password.length < 6) throw new Error("Password must be at least 6 characters.");

  const db = loadDb();
  if (db.users.some((u) => u.email.toLowerCase() === email)) throw new Error("Email already registered.");

  const passwordHash = await sha256Hex(password);
  const user: PortalUser = {
    id: uid("usr"),
    name,
    email,
    passwordHash,
    role: "student",
    status: "active",
    createdAt: nowIso(),
  };
  db.users.unshift(user);
  saveDb(db);
}

export async function loginUser(input: { email: string; password: string }) {
  const email = input.email.trim().toLowerCase();
  const password = input.password;
  const db = loadDb();
  const user = db.users.find((u) => u.email.toLowerCase() === email);
  if (!user) throw new Error("Invalid credentials.");
  if (user.status !== "active") throw new Error("Your account is disabled.");
  const hash = await sha256Hex(password);
  if (hash !== user.passwordHash) throw new Error("Invalid credentials.");
  db.currentUserId = user.id;
  saveDb(db);
}

export function logoutUser() {
  const db = loadDb();
  db.currentUserId = undefined;
  saveDb(db);
}

export function listCategories() {
  const db = loadDb();
  return db.categories.slice().sort((a, b) => a.name.localeCompare(b.name));
}

export function addLostItem(input: Omit<LostItem, "id" | "createdAt" | "status" | "userId">, userId: string) {
  if (!isBrowserEnv()) throw new Error("This action is only available in the browser.");
  const db = loadDb();
  const item: LostItem = {
    id: uid("lost"),
    userId,
    itemName: input.itemName.trim(),
    categoryId: input.categoryId,
    date: input.date,
    location: input.location.trim(),
    description: input.description.trim(),
    imageDataUrl: input.imageDataUrl,
    status: "Open",
    createdAt: nowIso(),
  };
  db.lostItems.unshift(item);
  saveDb(db);
  return item.id;
}

export function addFoundItem(input: Omit<FoundItem, "id" | "createdAt" | "status" | "userId">, userId: string) {
  if (!isBrowserEnv()) throw new Error("This action is only available in the browser.");
  const db = loadDb();
  const item: FoundItem = {
    id: uid("found"),
    userId,
    itemName: input.itemName.trim(),
    categoryId: input.categoryId,
    date: input.date,
    location: input.location.trim(),
    description: input.description.trim(),
    imageDataUrl: input.imageDataUrl,
    status: "Open",
    createdAt: nowIso(),
  };
  db.foundItems.unshift(item);
  saveDb(db);
  return item.id;
}

export function getLostItem(id: string) {
  const db = loadDb();
  return db.lostItems.find((i) => i.id === id);
}

export function getFoundItem(id: string) {
  const db = loadDb();
  return db.foundItems.find((i) => i.id === id);
}

export function listLostItems() {
  const db = loadDb();
  return db.lostItems.slice();
}

export function listFoundItems() {
  const db = loadDb();
  return db.foundItems.slice();
}

export function searchItems(input: {
  q?: string;
  type?: "all" | "lost" | "found";
  categoryId?: string;
  location?: string;
  dateFrom?: string;
  dateTo?: string;
}) {
  const db = loadDb();
  const q = (input.q ?? "").trim().toLowerCase();
  const type = input.type ?? "all";
  const categoryId = input.categoryId ?? "";
  const location = (input.location ?? "").trim().toLowerCase();
  const dateFrom = input.dateFrom ?? "";
  const dateTo = input.dateTo ?? "";

  const match = (x: { itemName: string; description: string; categoryId: string; location: string; date: string }) => {
    if (q) {
      const hay = `${x.itemName} ${x.description}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    if (categoryId && x.categoryId !== categoryId) return false;
    if (location && !x.location.toLowerCase().includes(location)) return false;
    if (dateFrom && x.date < dateFrom) return false;
    if (dateTo && x.date > dateTo) return false;
    return true;
  };

  const out: Array<
    | ({ itemType: "lost" } & LostItem)
    | ({ itemType: "found" } & FoundItem)
  > = [];

  if (type === "all" || type === "lost") {
    for (const i of db.lostItems) if (match(i)) out.push({ itemType: "lost", ...i });
  }
  if (type === "all" || type === "found") {
    for (const i of db.foundItems) if (match(i)) out.push({ itemType: "found", ...i });
  }

  out.sort((a, b) => (a.date === b.date ? (a.createdAt < b.createdAt ? 1 : -1) : a.date < b.date ? 1 : -1));
  return out;
}

export function listClaimsForUser(userId: string) {
  const db = loadDb();
  return db.claims.filter((c) => c.userId === userId).slice().sort((a, b) => (a.createdAt < b.createdAt ? 1 : -1));
}

export function listPendingClaims() {
  const db = loadDb();
  return db.claims.filter((c) => c.status === "Pending").slice().sort((a, b) => (a.createdAt < b.createdAt ? 1 : -1));
}

export function createClaim(input: { userId: string; itemType: "lost" | "found"; itemId: string; proofDetails: string }) {
  const db = loadDb();
  const proofDetails = input.proofDetails.trim();
  if (!proofDetails) throw new Error("Proof details are required.");

  const exists = db.claims.some(
    (c) => c.userId === input.userId && c.itemType === input.itemType && c.itemId === input.itemId && c.status === "Pending",
  );
  if (exists) throw new Error("You already have a pending claim for this item.");

  const item = input.itemType === "lost" ? db.lostItems.find((i) => i.id === input.itemId) : db.foundItems.find((i) => i.id === input.itemId);
  if (!item) throw new Error("Item not found.");
  if (item.status === "Returned") throw new Error("This item is already returned.");

  const claim: Claim = {
    id: uid("clm"),
    userId: input.userId,
    itemType: input.itemType,
    itemId: input.itemId,
    proofDetails,
    status: "Pending",
    createdAt: nowIso(),
  };
  db.claims.unshift(claim);
  db.notifications.unshift({
    id: uid("ntf"),
    message: `New claim submitted for ${input.itemType} item`,
    createdAt: nowIso(),
    isRead: false,
  });
  saveDb(db);
  return claim.id;
}

export function decideClaim(input: { adminId: string; claimId: string; decision: "approve" | "reject" }) {
  const db = loadDb();
  const claim = db.claims.find((c) => c.id === input.claimId);
  if (!claim) throw new Error("Claim not found.");
  if (claim.status !== "Pending") throw new Error("Claim already decided.");

  claim.status = input.decision === "approve" ? "Approved" : "Rejected";
  claim.decidedBy = input.adminId;
  claim.decidedAt = nowIso();

  // Trigger-like behavior: approved => item becomes Returned
  if (claim.status === "Approved") {
    if (claim.itemType === "lost") {
      const item = db.lostItems.find((i) => i.id === claim.itemId);
      if (item) item.status = "Returned";
    } else {
      const item = db.foundItems.find((i) => i.id === claim.itemId);
      if (item) item.status = "Returned";
    }
  }

  db.notifications.unshift({
    id: uid("ntf"),
    userId: claim.userId,
    message: `Your claim was ${claim.status.toLowerCase()}.`,
    createdAt: nowIso(),
    isRead: false,
  });

  db.adminLogs.unshift({
    id: uid("log"),
    adminId: input.adminId,
    action: input.decision === "approve" ? "CLAIM_APPROVED" : "CLAIM_REJECTED",
    details: `Claim ${claim.id}`,
    createdAt: nowIso(),
  });

  saveDb(db);
}

export function listUsers() {
  const db = loadDb();
  return db.users.slice().sort((a, b) => (a.createdAt < b.createdAt ? 1 : -1));
}

export function setUserStatus(input: { adminId: string; userId: string; status: "active" | "disabled" }) {
  const db = loadDb();
  const user = db.users.find((u) => u.id === input.userId);
  if (!user) throw new Error("User not found.");
  if (user.role === "admin") throw new Error("Cannot change admin status.");
  user.status = input.status;
  db.adminLogs.unshift({
    id: uid("log"),
    adminId: input.adminId,
    action: "USER_STATUS",
    details: `${user.email} -> ${input.status}`,
    createdAt: nowIso(),
  });
  saveDb(db);
}

export function deleteListing(input: { adminId: string; itemType: "lost" | "found"; itemId: string }) {
  const db = loadDb();
  if (input.itemType === "lost") db.lostItems = db.lostItems.filter((i) => i.id !== input.itemId);
  else db.foundItems = db.foundItems.filter((i) => i.id !== input.itemId);
  db.adminLogs.unshift({
    id: uid("log"),
    adminId: input.adminId,
    action: "LISTING_DELETE",
    details: `${input.itemType}:${input.itemId}`,
    createdAt: nowIso(),
  });
  saveDb(db);
}

export function listNotifications(userId?: string) {
  const db = loadDb();
  const rows = db.notifications.filter((n) => !n.userId || n.userId === userId);
  return rows.slice().sort((a, b) => (a.createdAt < b.createdAt ? 1 : -1));
}

export function markNotificationsRead(userId: string) {
  const db = loadDb();
  for (const n of db.notifications) if (n.userId === userId) n.isRead = true;
  saveDb(db);
}
