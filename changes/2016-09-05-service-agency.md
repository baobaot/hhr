### store

```

ALTER TABLE `store` ADD `service_agency_id` INT(10) NOT NULL DEFAULT '0' COMMENT '默认服务合伙人（派单专用）' AFTER `marketing_id`;

```

### order

```

ALTER TABLE `order` ADD `original_agency_id` INT(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '订单原始归属合伙人' AFTER `agency_id`;
ALTER TABLE `order` ADD INDEX(`original_agency_id`);

```