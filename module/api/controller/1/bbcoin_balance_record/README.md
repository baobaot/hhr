## 抱抱币&余额

### 抱抱币流水列表

API
```
api/1/bbcoin_balance_record/bbcoin_record
```
Method
- post

Request
- page_no \[\(密\)\] **当前页数,起始为1**
- store_id \[\(必\)\(密\)\] **店铺id**
- time_condition\[\(必\)\(密\)\] **时间筛选\(1:最近1个月,2:最近3个月,3:最近半年,4:半年前,'':全部\)**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response

```
{
  "flag": 0,
  "message": "success",
  "response": {
    "bbcoin_list": [
      {
        "id": "282",
        "bbcoin": "-120",
        "add_time": "2016-09-19 17:12:17",
        "res_name": "商品兑换"
      },
      {
        "id": "281",
        "bbcoin": "5800",
        "add_time": "2016-09-09 17:57:48",
        "res_name": "白条支付返还"
      }
    ],
    "bbcoin": "24530643.50",
    "pages": {
      "page_no": "1",
      "pages": 3
    }
  }
}
```

### 抱抱币详情

API
```
api/1/bbcoin_balance_record/bbcoin_record_detail
```
Method
- post

Request
- bbcoin_record_id \[\(必\)\] **抱抱币流水ID**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response
```
{
  "flag": 0,
  "message": "success",
  "response": {
    "bbcoin_record": {
      "id": "281",
      "bbcoin": "5800",
      "add_time": "2016-09-09 17:57:48",
      "extra": "白条自动返还，数量 5800;",
      "res_name": "白条支付返还",
      "order_code": ""
    }
  }
}
```

### 余额流水列表

API
```
api/1/bbcoin_balance_record/balance_record
```
Method
- post

Request
- page_no \[\(密\)\] **当前页数,起始为1**
- store_id \[\(必\)\(密\)\] **店铺id**
- time_condition\[\(必\)\(密\)\] **时间筛选\(1:最近1个月,2:最近3个月,3:最近半年,4:半年前,'':全部\)**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response

```
{
  "flag": 0,
  "message": "success",
  "response": {
    "user_money_list": [
      {
        "id": "146",
        "user_money": "-936.00",
        "add_time": "2016-09-19 17:12:17",
        "res_name": "进货"
      },
      {
        "id": "144",
        "user_money": "200.00",
        "add_time": "2016-09-09 17:54:34",
        "res_name": "白条支付返还"
      }
    ],
    "user_money": "4318762.00",
    "pages": {
      "page_no": "1",
      "pages": 1
    }
  }
}
```

### 抱抱币详情

API
```
api/1/bbcoin_balance_record/balance_record_detail
```
Method
- post

Request
- balance_record_id \[\(必\)\] **余额流水ID**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response
```
{
  "flag": 0,
  "message": "success",
  "response": {
    "bbcoin_record": {
      "id": "169",
      "bbcoin": "12555",
      "order_id": "1030",
      "add_time": "2016-08-06 11:11:23",
      "extra": "白条自动返还，数量 12; 变更为: 12555; 变更备注: ererer",
      "res_name": "白条支付返还",
      "order_code": "2016080411030"
    }
  }
}
```