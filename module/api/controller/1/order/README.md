## 订单相关接口

### 合伙人进货记录

API

```
api/1/order/get_order_list
```

Method

- post

Request

- page_no \[\(密\)\] **当前页\(不必填\)**
- store_id \[\(密\)\] **分店店铺ID\(如果要查看总店下分店所有的订单,则store_id置为空\)**
- progress \[\(必\)\(密\)\] **订单过程筛选\(5:配送中,10:已到货,15:撤单,'':全部\)**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response

```
// 待补充
```

### 掌柜进货记录

API
```
api/1/order/get_order_list
```
Method
- post

Request
- page_no \[\(密\)\] **当前页\(不必填\)**
- store_id \[\(密\)\] **分店店铺ID\(如果要查看总店下分店所有的订单,则store_id置为空\)**
- progress \[\(必\)\(密\)\] **订单过程筛选\(5:配送中,10:已到货,15:撤单,'':全部\)**
- time_condition \[\(必\)\(密\)\] **时间筛选\(1:最近1个月,2:最近3个月,3:最近半年,4:半年前,'':全部\)**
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
    "order_list": [
      {
        "id": "2016100911286", //订单编号
        "type": "5",
        "price": "2000.00", //实际支付价格
        "diff_price": "0",
        "is_diff_price": "0",
        "diff_sum_price": "0.00",
        "post_price": "0.00",
        "goods_num": "2",
        "exchange_num": "5",
        "user_id": "45708",
        "store_id": "312",
        "agency_id": "45123",
        "original_agency_id": "0",
        "marketing_id": "45123",
        "receiver": "", //收货人姓名
        "mobile": "18609898585", //收货人手机号
        "province": "",
        "city": "",
        "district": "",
        "address": "", //收货人详细地址
        "dealer_address": "",
        "invoice_type": "1",
        "invoice_title": "",
        "invoice_no": "",
        "invoice_code": "",
        "deliver_type": "1",
        "deliver_time": "0000-00-00 00:00:00",
        "express_receiver_time": "0000-00-00 00:00:00",
        "receiver_time": "0000-00-00 00:00:00",
        "pay_type": "1",
        "pay_account": "0",
        "pay_time": "0000-00-00 00:00:00",
        "pay_bbcoin": "300.00",
        "diff_sum_bbcoin": "0.00",
        "pay_user_money": "2000.00",
        "transaction_id": "",
        "express_id": "0",
        "express_name": "",
        "express_note": "",
        "express_no": "",
        "is_assigned": "0",
        "assigned_id": "0",
        "other_assigned_name": "",
        "other_assigned_mobile": "",
        "confirm_money_time": "0000-00-00 00:00:00",
        "progress": "1", //订单状态('1' => '待收款','3' => '等待配送','5' => '配送中','10' => '配送完成','15' => '订单取消')
        "cancel_order_user_id": "0",
        "cancel_order_time": "0000-00-00 00:00:00",
        "confirm_money_note": "",
        "confirm_money_name": "",
        "note": "",
        "task_desc": "",
        "task_user_id": "0",
        "reason": "",
        "score": "2000",
        "status": "1",
        "update_time": "2016-10-09 11:30:06",
        "add_time": "2016-10-09 11:30:06", //下单时间
        "is_enable": "0",
        "is_pay": "0",
        "payoff_person": "暂无",
        "payoff_money": "0.0",
        "payoff_time": "暂无",
        "confirm_payoff_time": "0000-00-00 00:00:00",
        "payoff_extra": "暂无",
        "is_payoff": "0",
        "is_ious": "1",
        "delivery_note_status": "0",
        "make_invoice_status": "0",
        "make_invoice_time": "0000-00-00 00:00:00",
        "goods_type_num": "1",
        "store_title": "二发店沙河口区", //店铺名称
        "bbcoin": "0",
        "is_bbcoin_enable": "1"
      },
      {
        "id": "2016080411027",
        "type": "5",
        "price": "60.00",
        "diff_price": "0",
        "is_diff_price": "0",
        "diff_sum_price": "0.00",
        "post_price": "0.00",
        "goods_num": "1",
        "exchange_num": "0",
        "user_id": "45708",
        "store_id": "312",
        "agency_id": "45123",
        "original_agency_id": "0",
        "marketing_id": "45123",
        "receiver": "",
        "mobile": "18609898585",
        "province": "",
        "city": "",
        "district": "",
        "address": "",
        "dealer_address": "",
        "invoice_type": "1",
        "invoice_title": "",
        "invoice_no": "",
        "invoice_code": "",
        "deliver_type": "1",
        "deliver_time": "2016-08-04 19:13:56",
        "express_receiver_time": "0000-00-00 00:00:00",
        "receiver_time": "2016-08-04 19:13:58",
        "pay_type": "1",
        "pay_account": "0",
        "pay_time": "2016-09-09 17:41:43",
        "pay_bbcoin": "0.00",
        "diff_sum_bbcoin": "0.00",
        "pay_user_money": "0.00",
        "transaction_id": "",
        "express_id": "0",
        "express_name": "",
        "express_note": "",
        "express_no": "",
        "is_assigned": "1",
        "assigned_id": "45123",
        "other_assigned_name": "",
        "other_assigned_mobile": "",
        "confirm_money_time": "0000-00-00 00:00:00",
        "progress": "10",
        "cancel_order_user_id": "0",
        "cancel_order_time": "0000-00-00 00:00:00",
        "confirm_money_note": "",
        "confirm_money_name": "",
        "note": "",
        "task_desc": "",
        "task_user_id": "0",
        "reason": "",
        "score": "60",
        "status": "1",
        "update_time": "2016-10-10 14:28:49",
        "add_time": "2016-08-04 19:11:48",
        "is_enable": "0",
        "is_pay": "1",
        "payoff_person": "暂无",
        "payoff_money": "0.0",
        "payoff_time": "暂无",
        "confirm_payoff_time": "0000-00-00 00:00:00",
        "payoff_extra": "暂无",
        "is_payoff": "0",
        "is_ious": "1",
        "delivery_note_status": "4",
        "make_invoice_status": "0",
        "make_invoice_time": "0000-00-00 00:00:00",
        "goods_type_num": "1",
        "store_title": "二发店沙河口区",
        "bbcoin": "0",
        "is_bbcoin_enable": "1"
      }
    ]
  }
}


or


{
  "flag": 1,
  "message": "暂无数据"
}
```

### 合伙人、掌柜进货记录订单详情,合伙人配送中心订单详情

API
```
api/1/order/get_order_detail
```
Method
- post

Request
- store_id \[\(必\)\(密\)\] **分店店铺ID**
- order_id \[\(必\)\(密\)\] **订单编号,如:2016100911286**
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
    "id": "2016100911286", //订单编号
    "type": "5",
    "price": "2000.00", //实际支付价格
    "diff_price": "0",
    "is_diff_price": "0",
    "diff_sum_price": "0.00",
    "post_price": "0.00",
    "goods_num": "2",
    "exchange_num": "5",
    "user_id": "45708",
    "store_id": "312",
    "agency_id": "45123",
    "original_agency_id": "0",
    "marketing_id": "45123",
    "receiver": "", //收货人姓名
    "mobile": "18609898585", //收货人手机号
    "province": "",
    "city": "",
    "district": "",
    "address": "", //收货人详细地址
    "dealer_address": "",
    "invoice_type": "1",
    "invoice_title": "",
    "invoice_no": "",
    "invoice_code": "",
    "deliver_type": "1",
    "deliver_time": "0000-00-00 00:00:00",
    "express_receiver_time": "0000-00-00 00:00:00",
    "receiver_time": "0000-00-00 00:00:00",
    "pay_type": "1",
    "pay_account": "0",
    "pay_time": "0000-00-00 00:00:00",
    "pay_bbcoin": "300.00",
    "diff_sum_bbcoin": "0.00",
    "pay_user_money": "2000.00",
    "transaction_id": "",
    "express_id": "0",
    "express_name": "",
    "express_note": "",
    "express_no": "",
    "is_assigned": "0",
    "assigned_id": "0",
    "other_assigned_name": "",
    "other_assigned_mobile": "",
    "confirm_money_time": "0000-00-00 00:00:00",
    "progress": "1", //订单状态('1' => '待收款','3' => '等待配送','5' => '配送中','10' => '配送完成','15' => '订单取消')
    "cancel_order_user_id": "0",
    "cancel_order_time": "0000-00-00 00:00:00",
    "confirm_money_note": "",
    "confirm_money_name": "",
    "note": "", //订单备注
    "task_desc": "",
    "task_user_id": "0",
    "reason": "",
    "score": "2000",
    "status": "1",
    "update_time": "2016-10-09 11:30:06",
    "add_time": "2016-10-09 11:30:06", //下单日期
    "is_enable": "0",
    "is_pay": "0",
    "payoff_person": "暂无",
    "payoff_money": "暂无",
    "payoff_time": "暂无",
    "confirm_payoff_time": "0000-00-00 00:00:00",
    "payoff_extra": "暂无",
    "is_payoff": "0",
    "is_ious": "1",
    "delivery_note_status": "0",
    "make_invoice_status": "0",
    "make_invoice_time": "0000-00-00 00:00:00",
    "is_bbcoin_enable": "1",
    "bbcoin": "0",
    "store_type": "100",
    "order_relation_list": [ //商品列表
      {
        "id": "2027",
        "order_id": "1286",
        "user_id": "45708",
        "goods_id": "49",
        "sku_id": "170",
        "sku_snapshot_id": "0",
        "goods_num": "2",
        "goods_price": "1000.00",
        "cup_type": "0",
        "small_cup": "0",
        "middle_cup": "0",
        "big_cup": "0",
        "real_price": "2000.00",
        "diff_sum_price": "0.00",
        "addon_price": "0.00",
        "is_coupon": "0",
        "is_gift": "0",
        "is_promotion": "0",
        "status": "1",
        "update_time": "2016-10-09 11:30:06",
        "add_time": "2016-10-09 11:30:06",
        "goods_info": {
          "id": "49",
          "category_id": "19",
          "title": "驴鞭",
          "unit": "个",
          "cube": "0.00",
          "intro": "谁的",
          "gift": "",
          "content": "&lt;p&gt;很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长很长&lt;/p&gt;",
          "price": "1000.00",
          "market_price": "20000.00",
          "bbcoin": "55.00",
          "stock": "9999",
          "view_order": "999",
          "cover": "http://2.dev.app.baobaot.com/static/upload/2016/07/14/list_20160714204712000000_1_29078_91.jpg",
          "goods_weight": "0",
          "sale_count": "0",
          "is_hot": "0",
          "is_recommend": "0",
          "is_new": "0",
          "is_sale": "1",
          "is_init": "1",
          "discount": "",
          "status": "1",
          "update_time": "2016-08-17 16:00:36",
          "add_time": "2016-07-14 20:47:49"
        }
      }
    ],
    "order_cup_list": [], //杯桶配送列表
    "order_exchange_list": [//兑换商品列表
      {
        "id": "122",
        "order_id": "1286",
        "user_id": "45698",
        "goods_id": "53",
        "sku_id": "171",
        "exchange_type": "bbcoin",
        "goods_num": "5",
        "goods_price": "60.00",
        "real_price": "300.00",
        "diff_sum_price": "0.00",
        "addon_price": "0.00",
        "status": "1",
        "update_time": "2016-10-09 11:30:06",
        "add_time": "2016-10-09 11:30:06",
        "goods_info": {
          "id": "53",
          "category_id": "19",
          "title": "抱抱币贵",
          "unit": "组",
          "cube": "0.00",
          "intro": "抱抱币换就是贵",
          "gift": "",
          "content": "&lt;p&gt;就是贵&lt;/p&gt;",
          "price": "1.00",
          "market_price": "1.50",
          "bbcoin": "10000.00",
          "stock": "1",
          "view_order": "999",
          "cover": "http://2.dev.app.baobaot.com/static/upload/2016/07/28/list_20160728123927000000_1_351326_27.jpg",
          "goods_weight": "0",
          "sale_count": "0",
          "is_hot": "0",
          "is_recommend": "0",
          "is_new": "0",
          "is_sale": "1",
          "is_init": "1",
          "discount": "",
          "status": "1",
          "update_time": "2016-08-01 16:03:57",
          "add_time": "2016-07-28 12:58:59"
        }
      }
    ],
    "actual_payment": [
      {
        "type": "bbcoin",
        "value": "300.00",
        "name": "抱抱币"
      },
      {
        "type": "balance",
        "value": "2000.00",
        "name": "余额"
      }
    ],
    "actual_price": "0.00",
    "server_time": "2016-10-18 16:58:45",
    "store_info": {
      "id": "312",
      "user_id": "45708",
      "owner_id": "45698",
      "agency_id": "45123",
      "marketing_id": "45123",
      "service_agency_id": "0",
      "type": "100",
      "movie_type": "0",
      "cinema_type": "0",
      "cinema_investment_manager_id": "0",
      "cinema_manager_id": "0",
      "cinema_assistant_id": "0",
      "zzb_id": "0",
      "title": "电影院", //店铺名称
      "title_branch": "三里屯", //店铺分支名称
      "cover": "/2016/07/18/14688209887233.png",
      "social_credit_code": "",
      "company": "",
      "store_order": "2",
      "is_chain": "1",
      "province": "",
      "province_id": "110000",
      "city": "",
      "city_id": "110100",
      "district": "",
      "district_id": "110105",
      "address": "北京市朝阳区三里屯街道蕉叶(三里屯店)北京凯富国际",
      "longitude": "116.45662600",
      "latitude": "39.93248500",
      "machine_serial": "",
      "score": "0",
      "level": "1",
      "status": "1",
      "sign_user_id": "45123",
      "sign_time": "2016-07-18 13:50:02",
      "sign_status": "0",
      "add_time": "2016-07-18 13:50:02",
      "update_time": "2016-10-14 12:21:22",
      "stop_reason": "",
      "is_old": "0",
      "is_init": "0",
      "is_allow_credit": "1",
      "extra": "",
      "is_enable": "0",
      "is_delete": "1"
    }
  }
}
```