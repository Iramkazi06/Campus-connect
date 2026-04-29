# Viva Questions (With Answers)

1. What is normalization and why is it used?
Answer: Normalization organizes tables to reduce redundancy and avoid update anomalies. Here, categories and users are separate tables referenced by foreign keys.

2. What is the difference between primary key and foreign key?
Answer: A primary key uniquely identifies a row in a table. A foreign key references a primary key in another table to enforce valid relationships.

3. Why do we use password hashing?
Answer: To avoid storing plain-text passwords. Hashing makes it hard to recover the original password even if the DB is leaked. This project uses `password_hash()` and `password_verify()`.

4. What is a session in PHP?
Answer: A session stores user data across requests on the server. Here we store logged-in user info in `$_SESSION['user']`.

5. What is the difference between INNER JOIN and LEFT JOIN?
Answer: INNER JOIN returns rows only when both tables match. LEFT JOIN returns all rows from the left table plus matching rows from the right table (or NULL when no match).

6. Where are INNER JOIN and LEFT JOIN used in this project?
Answer: Lost/Found listing pages use INNER JOIN to show category and reporter. Claims and search use LEFT JOIN to attach optional item details.

7. What is a database view?
Answer: A stored query that behaves like a virtual table. This project has `v_items_all` to unify lost + found items for reporting.

8. What is a trigger and why is it used here?
Answer: A trigger automatically runs on table events. Here, when a claim becomes Approved, a trigger updates the related item status to Returned.

9. What is a stored procedure and why is it used here?
Answer: A stored procedure is a reusable SQL program stored in the database. Here `sp_monthly_lost_found_report(year, month)` generates a monthly summary.

10. What is indexing and why do we index `item_name` and `category_id`?
Answer: Indexes speed up searches and filters. Searching by keyword and filtering by category are common operations in this portal.

11. What is cascading delete and where is it used?
Answer: Cascading delete automatically deletes dependent rows. If a user is deleted, their items and claims are deleted due to `ON DELETE CASCADE`.

12. How do you prevent SQL injection in PHP?
Answer: Use prepared statements with bound parameters (PDO). This project uses `$pdo->prepare()` and `$stmt->execute([$param])`.

