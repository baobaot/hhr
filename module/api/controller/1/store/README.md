## 门店相关接口

### 获取店铺&用户信息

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
    "cover": "http://2.dev.app.baobaot.com/static/upload/2016/07/18/14688209887233.png",
    "title": "电影院",
    "title_branch": "三里屯",
    "realname": "孙宇晨",
    "mobile": "18609898585",
    "weixin": "",
    "type": null,
    "is_allow_credit": null,
    "province": "北京市",
    "city": "北京市",
    "district": "朝阳区",
    "address": "北京市朝阳区三里屯街道蕉叶(三里屯店)北京凯富国际",
    "status": "1",
    "bbcoin": "1698.00",
    "user_money": "462000.00",
    "store_score": "60",
    "device_num": "7",
    "agency_realname": "哦孙舟子",
    "agency_mobile": "18888888888"
  }
}
```
