## 抱抱币&余额

### 抱抱币流水列表

API
```
api/1/bbcoin_balance_record/bbcoin_record
```
Method
- post

Request
- page_no **当前页数,起始为1**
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
    "bbcoin_list": {
      "2016-09": [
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
      "2016-08": [
        {
          "id": "218",
          "bbcoin": "-10120",
          "add_time": "2016-08-19 18:46:05",
          "res_name": "商品兑换"
        },
        {
          "id": "188",
          "bbcoin": "12000",
          "add_time": "2016-08-12 18:49:38",
          "res_name": "终端兑换返还合伙人"
        }
      ],
      "2016-07": [
        {
          "id": "99",
          "bbcoin": "-3",
          "add_time": "2016-07-29 17:10:25",
          "res_name": "进货"
        },
        {
          "id": "93",
          "bbcoin": "38000",
          "add_time": "2016-07-26 16:35:07",
          "res_name": "白条支付返还"
        }
      ]
    },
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
      "res_name": "白条支付返还"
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
- page_no **当前页数,起始为1**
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
    "user_money_list": {
      "2016-09": [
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
      "2016-08": [
        {
          "id": "111",
          "user_money": "-20.00",
          "add_time": "2016-08-31 18:51:56",
          "res_name": "进货"
        },
        {
          "id": "79",
          "user_money": "3.00",
          "add_time": "2016-08-06 11:11:07",
          "res_name": "白条支付返还"
        }
      ],
      "2016-07": [
        {
          "id": "50",
          "user_money": "-10.00",
          "add_time": "2016-07-29 17:10:25",
          "res_name": "进货"
        },
        {
          "id": "25",
          "user_money": "5000000.00",
          "add_time": "2016-07-22 15:06:28",
          "res_name": "管理员添加"
        }
      ]
    },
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
    "balance_record": {
      "id": "144",
      "user_money": "200.00",
      "add_time": "2016-09-09 17:54:34",
      "extra": "白条支付返还，金额 200.00;",
      "res_name": "白条支付返还"
    }
  }
}
```