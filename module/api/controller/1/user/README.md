## 用户相关接口

### 分店人员的首页

API
```
api/1/user/manager_index
```
Method
- post

Request
- device_id **用户设备号 \(不必填\)**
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
    "agency_realname": "哦孙舟子",
    "agency_mobile": "18888888888",
    "agency_bank_name": "和规范合格姐姐模棱两可",
    "agency_bank_code": "895623486874",
    "account_bank": "和",
    "marketing_realname": "哦孙舟子",
    "marketing_mobile": "18888888888",
    "store_level": 6, //等级
    "store_id": "307",
    "title": "三里屯电影院",
    "title_branch": "孙与晨国际影城",
    "store_address": "三里屯共同体北路",
    "store_type": "100", //门店类型
    "is_allow_credit": "1",
    "store_status": "2", //店铺状态
    "goods_baobaob_num": 5, //下单奖励
    "purchase_num": "144", //累计进货总箱数
    "purchase_money": "354437.20", //累计进货总金额
    "goods_category": "9", //商品种类
    "vocher_num": "0", //核销数量
    "bbcoin": "99857955.00", //抱抱币
    "user_money": "9663692.00", //用户余额
    "unread_msg_num": "95", //消息数
    "store_score": "354437", //积分
    "is_bbcoin_enable": "1", //是否打开抱抱币
    "device_num": "2", //设备数量
    "deliver_order_num": "1", //配送中订单
    "receiver_order_num": "31", //已收货订单
    "cancel_order_num": "0", //撤销订单
    "all_order_num": "122", //总订单
    "store_half_year_order_data": [ //进半年的进货金额及进货量
      {
        "month": "2016-05",
        "price_sum": "0.00",
        "order_sum": "0"
      },
      {
        "month": "2016-06",
        "price_sum": "0.00",
        "order_sum": "0"
      },
      {
        "month": "2016-07",
        "price_sum": "339357.20",
        "order_sum": "24"
      },
      {
        "month": "2016-08",
        "price_sum": "15080.00",
        "order_sum": "7"
      },
      {
        "month": "2016-09",
        "price_sum": "0.00",
        "order_sum": "0"
      },
      {
        "month": "2016-10",
        "price_sum": "0.00",
        "order_sum": "0"
      }
    ]
  }
}
```

### 总店人员的首页

API
```
api/1/user/main_store_index
```
Method
- post

Request
- device_id **用户设备号 \(不必填\)**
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
    "store_num": 2, //店铺总数
    "purchase_num": "145",
    "purchase_money": "354497.2",
    "goods_category": "10",
    "vocher_num": "0",
    "bbcoin": "99859653.00",
    "user_money": "10125692.00",
    "unread_msg_num": "95",
    "store_score": "354437",
    "is_bbcoin_enable": "1",
    "device_num": "9",
    "deliver_order_num": "1",
    "receiver_order_num": "32",
    "cancel_order_num": "0",
    "all_order_num": "129",
    "store_half_year_order_data": [
      {
        "month": "2016-05",
        "price_sum": "0.00",
        "order_sum": "0"
      },
      {
        "month": "2016-06",
        "price_sum": "0.00",
        "order_sum": "0"
      },
      {
        "month": "2016-07",
        "price_sum": "339357.20",
        "order_sum": "24"
      },
      {
        "month": "2016-08",
        "price_sum": "15140.00",
        "order_sum": "8"
      },
      {
        "month": "2016-09",
        "price_sum": "0.00",
        "order_sum": "0"
      },
      {
        "month": "2016-10",
        "price_sum": "0.00",
        "order_sum": "0"
      }
    ]
  }
}
```

### 修改用户信息(账号设置)

API
```
api/1/user/update_user_info
```
Method
- post

Request
- realname \[\(必\)\(密\)\] **姓名**
- mobile \[\(必\)\(密\)\] **手机号**
- weixin \(密\)\] **微信号**
- password \(密\)\] **密码**
- confirm_password \(密\)\] **确认密码**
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

### 获取用户信息

API
```
api/1/user/get_user_info
```
Method
- post

Request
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
    "avatar": "http://2.dev.app.baobaot.com/images/checkin_default.jpg",
    "bank_code": "",
    "bank_name": "",
    "user_name": "18609898585", //登录名
    "mobile": "18609898585",
    "qq": "",
    "weixin": "11111",
    "realname": "孙宇晨11", //姓名
    "role_name": "终端总店用户",
    "store_house": "",
    "is_last_7day_init_stock": ""
  }
}
```
