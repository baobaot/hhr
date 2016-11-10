```sql
ALTER TABLE `order` CHANGE `address` `address` CHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' COMMENT '[无用]详细地址';
ALTER TABLE `order` ADD `dealer_address_id` INT(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '[合伙人]合伙人仓库地址ID' AFTER `address`;
ALTER TABLE `order` CHANGE `province` `province_code` CHAR(6) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '000000' COMMENT '[合伙人]省/直辖市' AFTER `dealer_address_id`;
ALTER TABLE `order` CHANGE `city` `city_code` CHAR(6) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '000000' COMMENT '[合伙人]市' AFTER `province_code`;
ALTER TABLE `order` CHANGE `district` `county_code` CHAR(6) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '000000' COMMENT '[合伙人]区/县' AFTER `city_code`;
ALTER TABLE `order` DROP `dealer_address_id`;
```