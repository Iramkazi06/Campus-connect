<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function lf_claim_create(int $userId, string $itemType, int $itemId, string $proof): void {
  if (!in_array($itemType, ['lost', 'found'], true)) {
    throw new RuntimeException('Invalid claim type.');
  }
  if ($itemId <= 0) throw new RuntimeException('Invalid item.');
  $proof = trim($proof);
  if ($proof === '') throw new RuntimeException('Proof details are required.');

  $pdo = lf_db();

  // Prevent claiming already returned items
  if ($itemType === 'lost') {
    $stmt = $pdo->prepare("SELECT status FROM lost_items WHERE id=?");
  } else {
    $stmt = $pdo->prepare("SELECT status FROM found_items WHERE id=?");
  }
  $stmt->execute([$itemId]);
  $row = $stmt->fetch();
  if (!$row) throw new RuntimeException('Item not found.');
  if ((string)$row['status'] === 'Returned') throw new RuntimeException('This item is already returned.');

  // One pending claim per user per item
  $stmt = $pdo->prepare("SELECT id FROM claims WHERE user_id=? AND item_type=? AND item_id=? AND status='Pending' LIMIT 1");
  $stmt->execute([$userId, $itemType, $itemId]);
  if ($stmt->fetch()) throw new RuntimeException('You already have a pending claim for this item.');

  $stmt = $pdo->prepare("
    INSERT INTO claims (user_id, item_type, item_id, proof_details, status, created_at)
    VALUES (?, ?, ?, ?, 'Pending', NOW())
  ");
  $stmt->execute([$userId, $itemType, $itemId, $proof]);
}

function lf_admin_log(int $adminId, string $action, string $details): void {
  $pdo = lf_db();
  $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details, created_at) VALUES (?, ?, ?, NOW())");
  $stmt->execute([$adminId, $action, $details]);
}

