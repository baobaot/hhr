### user

```sql

--在user表中增加是否允许开票字段
ALTER TABLE `user` ADD `invoice_switch` TINYINT(1) NULL DEFAULT '0' COMMENT '是否允许开票（0：不允许，1：允许）' AFTER `store_target_num`;