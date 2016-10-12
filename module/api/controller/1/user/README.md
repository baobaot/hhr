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
    "marketing_realname": "哦孙舟子",
    "marketing_mobile": "18888888888",
    "store_address": "三里屯共同体北路",
    "purchase_money": "354437.2", //累计进货总金额
    "purchase_num": "144", //累计进货总箱数
    "goods_category": "9", //商品种类
    "vocher_num": "0", //核销数量
    "unread_msg_num": "135", //消息数
    "account_bank": "和",
    "store_id": "307",
    "store_status": "2", //店铺状态
    "store_level": 6, //店铺等级
    "store_score": "354437", //积分
    "bbcoin": "99857955.00", //抱抱币
    "user_money": "9663692.00", //余额
    "is_bbcoin_enable": "1",
    "goods_baobaob_num": 5,
    "is_allow_credit": "1",
    "store_type": "100",
    "device_num": "2", //设备数量
    "deliver_order_num": "0", //配送中订单
    "receiver_order_num": "1", //已收货订单
    "cancel_order_num": "0", //撤销订单
    "all_order_num": "2", //总订单
    "store_half_year_order_data": [ //进半年的进货金额及进货量
      {
        "month": "2016-05",
        "price_sum": "0.00",
        "order_sum": 0
      },
      {
        "month": "2016-06",
        "price_sum": "0.00",
        "order_sum": 0
      },
      {
        "month": "2016-07",
        "price_sum": "339357.20",
        "order_sum": 24
      },
      {
        "month": "2016-08",
        "price_sum": "15080.00",
        "order_sum": 7
      },
      {
        "month": "2016-09",
        "price_sum": "0.00",
        "order_sum": 0
      },
      {
        "month": "2016-10",
        "price_sum": "0.00",
        "order_sum": 0
      }
    ]
  }
}
```
