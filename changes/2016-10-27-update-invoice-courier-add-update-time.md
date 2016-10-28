### invoice_courier

```sql

--在_表中增加修改时间字段
ALTER TABLE `invoice_courier` ADD `update_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '修改时间' AFTER `add_time`;
```

