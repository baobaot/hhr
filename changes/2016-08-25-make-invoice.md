### order

```sql

-- 在order表中添加开票状态和开票时间字段(make_invoice_status)
ALTER TABLE `order` ADD `make_invoice_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '开具发票状态（0：未开票，1：已开票）' AFTER `delivery_note_status`, ADD `make_invoice_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '开具发票时间' AFTER `make_invoice_status`;

--增加发票表
CREATE TABLE `baobaotang`.`invoice` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `user_id` INT(11) NOT NULL COMMENT '开票用户的ID' , `object_type` TINYINT(1) NULL DEFAULT NULL COMMENT '1：合伙人给掌柜开票，2：合伙人给自己开票', `company_name` VARCHAR(50) NOT NULL COMMENT '公司抬头' , `price_sum` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT '发票金额' , `type` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '0：增值税普通发票，1：增值税专用发票' , `taxpayer_number` VARCHAR(30) NOT NULL COMMENT '纳税人识别号' , `billing_address` VARCHAR(100) NOT NULL COMMENT '开票地址' , `billing_phone` VARCHAR(30) NOT NULL COMMENT '开票电话', `bank_name` VARCHAR(50) NOT NULL COMMENT '开票银行名称' , `bank_number` VARCHAR(50) NOT NULL COMMENT '银行账号', `recipient_name` VARCHAR(30) NOT NULL COMMENT '收件人姓名' , `recipient_phone` VARCHAR(30) NOT NULL COMMENT '收件人手机' , `recipient_area` VARCHAR(50) NOT NULL COMMENT '收件人地区' , `recipient_address` VARCHAR(200) NOT NULL COMMENT '收件人邮寄地址' ,`change_amount_log` VARCHAR(100) NOT NULL COMMENT '可开票额度减少记录' ,`is_urgen` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '是否加急（0:不加急，1:加急）', `remark` TEXT NOT NULL DEFAULT NULL COMMENT '发票备注', `reject_remark` TEXT NOT NULL DEFAULT NULL COMMENT '驳回备注' , `add_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '开票时间' , `update_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '修改时间' , `status` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '发票状态（1：待开票，2：已开票，3：确认回款，0：已删除）' , `is_enable` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '是否是正常用户（1：正常用户，0：测试用户）' , PRIMARY KEY (`id`)) ENGINE = InnoDB;

--增加发票订单关联表
CREATE TABLE `baobaotang`.`invoice_relation` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `invoice_id` INT NOT NULL COMMENT '发票的id' , `order_id` INT NOT NULL COMMENT '订单id', `status` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '状态（0：无效，1：有效）', `add_time` DECIMAL NOT NULL DEFAULT '0000-00－00 00:00:00' COMMENT '添加时间', `update_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '修改时间' , PRIMARY KEY (`id`) ) ENGINE = InnoDB;

--增加发票快递表
CREATE TABLE `baobaotang`.`invoice_courier` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `invoice_id` INT(11) NOT NULL COMMENT '发票id' , `courier_number` VARCHAR(30) NOT NULL COMMENT '快递单号' , `courier_company_name` VARCHAR(30) NOT NULL COMMENT '快递公司名称' , `mailed_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '快递邮寄时间', `courier_remark` TEXT NOT NULL DEFAULT NULL COMMENT '备注' , `add_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '添加时间' , PRIMARY KEY (`id`) ) ENGINE = InnoDB;

--增加用户发票额度表
CREATE TABLE `baobaotang`.`user_invoice_amount` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `user_id` INT(11) NOT NULL COMMENT '用户ID' , `month` VARCHAR(7) NOT NULL COMMENT '月份' , `amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT '可开发票额度' , `object_type` TINYINT(1) NULL DEFAULT NULL  COMMENT '1：合伙人给掌柜开票，2：合伙人给自己开票', `add_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '添加时间' , `update_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '修改时间', PRIMARY KEY (`id`) ) ENGINE = InnoDB;

```