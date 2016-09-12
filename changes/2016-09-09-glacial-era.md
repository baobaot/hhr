### glacial_era

```sql

--增加冰川时代5任务表
CREATE TABLE `baobaotang`.`topic_glacial_era` ( `id` INT(11) NOT NULL AUTO_INCREMENT , `parent_id` INT(11) NOT NULL COMMENT '合伙人或市场人员ID' , `store_id` INT(11) NOT NULL , `src` VARCHAR(200) NOT NULL COMMENT '图片路径' , `upload_time` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '图片上传或修改时间' , `status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '0，待审核，1，已通过，2，已驳回', PRIMARY KEY (`id`) ) ENGINE = InnoDB;
```