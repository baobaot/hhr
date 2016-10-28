### invoice

```sql

--在invoice表中增加实开发票金额字段
ALTER TABLE `invoice` ADD `actual_price` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT '实开发票金额' AFTER `price_sum`;
```

