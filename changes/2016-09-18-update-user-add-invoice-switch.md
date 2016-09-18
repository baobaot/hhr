### user

```sql

--在user表中增加是否允许开票字段
ALTER TABLE `user` ADD `is_invoice` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '是否允许开票（0：不允许，1：允许）' AFTER `sell_store_bbcoin`;

```