### store

```

ALTER TABLE `store` ADD `service_agency_id` INT(10) NOT NULL DEFAULT '0' COMMENT '默认服务合伙人（派单专用）' AFTER `marketing_id`;

```