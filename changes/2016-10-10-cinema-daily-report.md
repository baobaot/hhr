### cinema_daily

```sql

--增加影院每日票房表
CREATE TABLE `baobaotang`.`cinema_daily_box_office` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `zzb_code` int(12) NOT NULL DEFAULT '0' COMMENT '专资办编码',
  `box_office` decimal(10,2) NOT NULL DEFAULT '0' COMMENT '当天票房',
  `audience` int(11) NOT NULL COMMENT '观影人数',
  `countshow` int(11) NOT NULL COMMENT '场次',
  `box_office_date` date DEFAULT NULL COMMENT '票房所属日期',
  `is_enable` tinyint(2) DEFAULT '1' COMMENT '是否可用',
   PRIMARY KEY (`id`)
) ENGINE=InnoDB;

--增加影院日报表
CREATE TABLE `baobaotang`.`cinema_daily_report` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `date` date NOT NULL COMMENT '日期',
  `box_office` decimal(10,2) default NULL COMMENT '票房',
  `viewers` int(11) default NULL COMMENT '观影人数',
  `order_money` decimal(10,2) NOT NULL COMMENT '进货金额',
  `spp` float default NULL,
  `province` varchar(20) DEFAULT NULL COMMENT '省份ID',
   PRIMARY KEY (`id`)
) ENGINE=InnoDB;