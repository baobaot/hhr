### verification_record

```sql

--增加核销记录表

CREATE TABLE `baobaotang`.`verification_record` ( `id` INT NOT NULL AUTO_INCREMENT , `user_id` INT NOT NULL COMMENT '用户ID', `store_id` INT NOT NULL COMMENT '店铺ID' , `platform_name` VARCHAR(50) NOT NULL COMMENT '平台名称' , `good_name` VARCHAR(100) NOT NULL COMMENT '商品名' , `code` VARCHAR(30) NOT NULL COMMENT '核销码' , `use_time` VARCHAR(150) NOT NULL COMMENT '使用时间' , `use_condition` VARCHAR(200) NOT NULL COMMENT '使用条件' , `bbcoin` INT(11) NOT NULL COMMENT '奖励抱抱币个数' , `add_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '核销时间' , PRIMARY KEY (`id`)) ENGINE = InnoDB;
