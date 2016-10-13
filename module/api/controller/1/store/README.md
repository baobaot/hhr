## 门店相关接口

### 获取店铺&用户信息(店铺信息设置)

API
```
api/1/store/get_store_and_user_info
```
Method
- post

Request
- store_id \[\(必\)\(密\)\] **分店店铺ID**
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
    "realname": "孙宇晨",
    "mobile": "18609898585",
    "weixin": "",
    "province": "北京市",
    "city": "北京市",
    "district": "朝阳区",
    "address": "北京市朝阳区三里屯街道蕉叶(三里屯店)北京凯富国际"
  }
}
```
