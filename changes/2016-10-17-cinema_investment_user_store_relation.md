### cinema_investment_user_store_relation

```sql

--增加影投对应的总店表

CREATE TABLE `baobaotang`.`cinema_investment_user_store_relation` ( `id` INT NOT NULL AUTO_INCREMENT , `cinema_investment_id` INT NOT NULL COMMENT '影投id' , `user_store_id` INT NOT NULL COMMENT '总店id' , `status` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '状态（0无效，1有效）' , `add_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '添加时间' , `update_time` TIMESTAMP on update CURRENT_TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '修改时间' , PRIMARY KEY (`id`)) ENGINE = InnoDB;