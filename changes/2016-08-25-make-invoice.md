### order

```sql

-- 在order表中添加开票状态和开票时间字段(make_invoice_status)
ALTER TABLE `order` ADD `make_invoice_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '开具发票状态（0：未开票，1：已开票）' AFTER `delivery_note_status`, ADD `make_invoice_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '开具发票时间' AFTER `make_invoice_status`;

-- 在store表中添加合伙人可开具发票额度字段(invoice_amount)
ALTER TABLE `store` ADD `invoice_amount` DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '合伙人可开票额度' AFTER `level`;

--增加发票表
CREATE TABLE `baobaotang`.`invoice` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `company_name` VARCHAR(50) NOT NULL COMMENT '公司抬头' , `price_sum` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT '发票金额' , `type` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '0：普通发票，1：增值税发票' , `recipient_name` VARCHAR(30) NOT NULL COMMENT '收件人姓名' , `recipient_phone` VARCHAR(30) NOT NULL COMMENT '收件人手机' , `recipient_area` VARCHAR(50) NOT NULL COMMENT '收件人地区' , `recipient_address` VARCHAR(200) NOT NULL COMMENT '收件人邮寄地址' , `add_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '开票时间' , `status` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '发票状态（1：待开票，2：已开票，0：已删除）' , `is_enable` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '是否是正常用户（1：正常用户，0：测试用户）' , PRIMARY KEY (`id`)) ENGINE = InnoDB;

--增加发票订单关联表
CREATE TABLE `baobaotang`.`invoice_relation` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `invoice_id` INT NOT NULL COMMENT '发票的id' , `order_id` INT NOT NULL COMMENT '订单id' , `status` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '状态（0；有效，1；无效）' , `add_time` DECIMAL NOT NULL DEFAULT '0000-00－00 00:00:00' COMMENT '添加时间', PRIMARY KEY (`id`) ) ENGINE = InnoDB;

```