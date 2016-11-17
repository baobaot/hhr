### order

```
ALTER TABLE `order` DROP `address`;
ALTER TABLE `order` CHANGE `reason` `reason` CHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '取消订单原因' AFTER `cancel_order_time`;
ALTER TABLE `order` CHANGE `is_pay` `is_pay` TINYINT(3) NOT NULL DEFAULT '1' COMMENT '[通用]用户行为，是否付款';
ALTER TABLE `order` CHANGE `is_payoff` `is_payoff` TINYINT(3) NOT NULL DEFAULT '0' COMMENT '[合伙人]即将废弃，是否审核过支付凭证 1:审核过 0:未审核';
ALTER TABLE `order` CHANGE `is_ious` `is_ious` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '[终端]是否使用赊账支付';
ALTER TABLE `order` CHANGE `confirm_money_note` `confirm_money_note` CHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '[合伙人]即将废弃，确认收钱备注', CHANGE `confirm_money_name` `confirm_money_name` CHAR(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '[合伙人]即将废弃，收款人姓名';
ALTER TABLE `order` DROP `express_receiver_time`;
ALTER TABLE `order` ADD `return_diff_time` DATETIME NOT NULL AFTER `receiver_time`;
ALTER TABLE `order` CHANGE `deliver_time` `deliver_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[通用]发货时间', CHANGE `receiver_time` `receiver_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[通用]收货时间', CHANGE `return_diff_time` `return_diff_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[合伙人]二级返还利润时间', CHANGE `pay_time` `pay_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[通用]支付时间', CHANGE `cancel_order_time` `cancel_order_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[通用]取消订单时间', CHANGE `confirm_money_time` `confirm_money_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[合伙人]扣款时间', CHANGE `payoff_time` `payoff_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[合伙人]即将废弃，付款时间', CHANGE `confirm_payoff_time` `confirm_payoff_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '[合伙人]即将废弃，助理确认支付凭证时间';
```

### user

```
ALTER TABLE `user` ADD `is_return_diff` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '[合伙人]是否二级合伙人返还差价给一级' AFTER `is_invoice`;
```

### goods

```
ALTER TABLE `goods` ADD `weight` DECIMAL(6,3) UNSIGNED NOT NULL DEFAULT '0' COMMENT '重量（kg）' AFTER `cube`;
ALTER TABLE `goods` CHANGE `cube` `cube` DECIMAL(10,6) UNSIGNED NOT NULL DEFAULT '0.000000' COMMENT '物品立方数', CHANGE `weight` `weight` DECIMAL(7,3) UNSIGNED NOT NULL DEFAULT '0.000' COMMENT '重量（kg）';
```