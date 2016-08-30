### order

```sql

-- 在order表中添加开票状态和开票时间字段(make_invoice_status)
ALTER TABLE `order` ADD `make_invoice_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '开具发票状态' AFTER `delivery_note_status`, ADD `make_invoice_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '开具发票时间' AFTER `make_invoice_status`;

-- 在store表中添加合伙人可开具发票额度字段(invoice_amount)
ALTER TABLE `store` ADD `invoice_amount` DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '合伙人可开票额度' AFTER `level`;
```