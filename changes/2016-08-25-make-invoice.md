### order

```sql

-- 添加开票状态和开票时间字段
ALTER TABLE `order` ADD `make_ invoice_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '开具发票状态' AFTER `delivery_note_status`, ADD `make_ invoice_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '开具发票时间' AFTER `make_ invoice_status`;

```