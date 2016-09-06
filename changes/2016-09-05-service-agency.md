### store

```

ALTER TABLE `store` ADD `service_agency_id` INT(10) NOT NULL DEFAULT '0' COMMENT '默认服务合伙人（派单专用）' AFTER `marketing_id`;

```

### order

```

ALTER TABLE `order` ADD `original_agency_id` INT(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '订单原始归属合伙人' AFTER `agency_id`;
ALTER TABLE `order` ADD INDEX(`original_agency_id`);

```

### order_delegation_record

```

--
-- 表的结构 `order_delegation_record`
--

CREATE TABLE IF NOT EXISTS `order_delegation_record` (
  `id` int(10) unsigned NOT NULL COMMENT '抱抱币记录主键id',
  `order_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '订单id',
  `original_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '原始归属用户ID',
  `target_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '目标归属用户ID',
  `role_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '用户角色',
  `admin_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '操作人id(如果是0则表示是系统添加)',
  `add_time` datetime NOT NULL COMMENT '添加时间',
  `res_id` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '类型'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='订单委派记录';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `order_delegation_record`
--
ALTER TABLE `order_delegation_record`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `order_delegation_record`
--
ALTER TABLE `order_delegation_record`
  MODIFY `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '抱抱币记录主键id';

```