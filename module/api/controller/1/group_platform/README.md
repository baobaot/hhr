## 核销

### 根据核销码查询核销信息

API
```
api/1/group_platform/get_coupon_by_verification_code
```
Method
- post

Request
- code \[\(必\)\] **核销码**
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
    "data": {
      "platform_name": "抱抱堂",
      "good_name": "iphone 9",
      "code": "498832704432",
      "use_time": "2016-10-01 - 2017-10-31",
      "use_condition": "<p>奖励个妹子。嘿嘿????</p>",
      "bbcoin": "98"
    }
  }
}
```

### 确认核销

API
```
api/1/group_platform/make_verification
```
Method
- post

Request
- code \[\(必\)\(密\)\] **核销码**
- store_id \[\(必\)\(密\)\] **店铺id**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response
```
{
  "flag": 0,
  "message": "success"
}
```

### 核销记录总数

API
```
api/1/group_platform/verification_record_count
```
Method
- post

Request
- store_id \[\(必\)\(密\)\] **店铺id**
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
    "count": "9"
  }
}
```

### 核销记录列表

API
```
api/1/group_platform/verification_record_list
```
Method
- post

Request
- page_no \[\(必\)\]
- store_id \[\(必\)\(密\)\] **店铺id**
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
    "verification_record_list": [
      {
        "id": "2",
        "user_id": "45123",
        "platform_name": "抱抱堂",
        "good_name": "抱抱堂爆米花1杯(中杯)",
        "code": "222",
        "use_time": "2015.08.22 - 2016.09.08，周一至周五 全天",
        "use_condition": "无最低消费限制；全场通用，不限品类",
        "bbcoin": "10",
        "add_time": "2016-09-30 19:45:26"
      },
      {
        "id": "1",
        "user_id": "45123",
        "platform_name": "抱抱堂",
        "good_name": "抱抱堂爆米花1杯(中杯)",
        "code": "111",
        "use_time": "2015.08.22 - 2016.09.08，周一至周五 全天",
        "use_condition": "无最低消费限制；全场通用，不限品类",
        "bbcoin": "10",
        "add_time": "2016-09-30 19:23:21"
      }
    ],
    "pages": {
      "page_no": "1",
      "pages": 1
    }
  }
}
```

### 核销记录详情

API
```
api/1/group_platform/verification_record_detail
```
Method
- post

Request
- id \[\(必\)\] **核销记录ID**
- store_id \[\(必\)\(密\)\] **店铺id**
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
    "verification_record": {
      "id": "1",
      "user_id": "45123",
      "store_id": "14",
      "platform_name": "抱抱堂",
      "good_name": "抱抱堂爆米花1杯(中杯)",
      "code": "111",
      "use_time": "2015.08.22 - 2016.09.08，周一至周五 全天",
      "use_condition": "无最低消费限制；全场通用，不限品类",
      "bbcoin": "10",
      "add_time": "2016-09-30 19:23:21"
    }
  }
}
```