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
      "good_name": "抱抱堂爆米花1杯(中杯)",
      "code": "1111",
      "use_time": "2015.08.22 - 2016.09.08，周一至周五 全天",
      "use_condition": "无最低消费限制；全场通用，不限品类",
      "bbcoin": "抱抱币10个"
    }
  }
}
```

### 确认核销

API
```
api/1/group_platform/verification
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
  "message": "success"
}
```