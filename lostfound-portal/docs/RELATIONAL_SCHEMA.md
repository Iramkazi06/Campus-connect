# Relational Schema

## users
- `id` PK
- `email` UNIQUE
- `role` ENUM('student','admin')
- `status` ENUM('active','disabled')

## categories
- `id` PK
- `name` UNIQUE

## lost_items
- `id` PK
- `user_id` FK -> `users.id` (ON DELETE CASCADE)
- `category_id` FK -> `categories.id` (ON DELETE RESTRICT)
- `status` ENUM('Open','Matched','Returned')
- Index: `item_name`, `category_id`, `item_date`

## found_items
- `id` PK
- `user_id` FK -> `users.id` (ON DELETE CASCADE)
- `category_id` FK -> `categories.id` (ON DELETE RESTRICT)
- `status` ENUM('Open','Matched','Returned')
- Index: `item_name`, `category_id`, `item_date`

## claims
- `id` PK
- `user_id` FK -> `users.id` (ON DELETE CASCADE)
- `decided_by` FK -> `users.id` (ON DELETE SET NULL)
- `item_type` ENUM('lost','found')
- `item_id` (points to `lost_items.id` or `found_items.id` based on `item_type`)
- Index: `(item_type, item_id)`, `status`

## notifications
- `id` PK
- `user_id` FK -> `users.id` (ON DELETE CASCADE), NULL = broadcast
- Index: `(user_id, is_read)`

## admin_logs
- `id` PK
- `admin_id` FK -> `users.id` (ON DELETE CASCADE)
- Index: `action`

