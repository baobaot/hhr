### order

```
ALTER TABLE `order` ADD `confirm_order_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[合伙人] 确认订单时间' AFTER `note`;
ALTER TABLE `order` ADD `confirm_order_user_id` INT(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '[合伙人] 确认订单人员ID' AFTER `note`;
```