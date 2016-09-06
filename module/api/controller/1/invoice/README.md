# 查询可开票额度
API
```
api/1/invoice/invoice_amount
```
Method
- post

Request
- object_type \[\(必\)\] **\[1: 合伙人给掌柜开票额度,2: 合伙人给自己开票额度\]**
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
    "amount": 20000
  }
}
```

# 已开发票列表
API
```
api/1/invoice/invoice_list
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
    "invoice_list": [
      {
        "id": "1",
        "price_sum": "10000.00",
        "add_time": "2016-08-30 07:16:17",
        "status": "1"
      }
    ]
  }
}
```
# 发票详情
API
```
api/1/invoice/invoice_detail
```
Method
- post

Request
- invoice_id \[\(必\)\] **发票ID**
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
    "invoice": {
      "id": "3",
      "user_id": "45123",
      "object_type": "1",
      "company_name": "抱抱堂",
      "price_sum": "20000.00",
      "type": "1",
      "taxpayer_number": "",
      "billing_address": "",
      "billing_phone": "",
      "bank_name": "",
      "bank_number": "",
      "recipient_name": "阿旺",
      "recipient_phone": "13121863219",
      "recipient_area": "北京市昌平区",
      "recipient_address": "天通西苑一区",
      "change_amount_log": "",
      "is_urgen": "0",
      "remark": "",
      "reject_remark": "",
      "add_time": "2016-08-31 15:20:13",
      "update_time": "0000-00-00 00:00:00",
      "status": "1",
      "is_enable": "1",
      "order_total": "2"
    }
  }
}
```
# 根据发票的ID查询该发票下的所有订单的详情
API
```
api/1/invoice/invoice_order_list
```
Method
- post

Request
- invoice_id \[\(必\)\] **发票ID**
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
        "id": "178",
        "deliver_time": "0000-00-00 00:00:00",
        "price": "240.00",
        "title": "噶哈",
        "order_no": "201602241178"
      },
      {
        "id": "179",
        "deliver_time": "0000-00-00 00:00:00",
        "price": "240.00",
        "title": "噶哈",
        "order_no": "201602241179"
      }
    ]
  }
}
```
# 给订单开具发票
API
```
api/1/invoice/make_invoice
```
Method
- post

Request
- order_ids \[\(必\)\] **订单ID集合,JSON格式: [1,2,3]**
- company_name \[\(必\)\] **公司抬头**
- price_sum \[\(必\)\] **发票金额**
- type \[\(必\)\] **发票类型**
- recipient_name \[\(必\)\] **收件人**
- recipient_phone \[\(必\)\] **收件人手机号**
- recipient_area \[\(必\)\] **收件人地区**
- recipient_address \[\(必\)\] **邮寄地址**
- taxpayer_number \[\(必\)\] **纳税人识别号**
- billing_address \[\(必\)\] **开票地址**
- billing_phone \[\(必\)\] **开票电话**
- bank_name \[\(必\)\] **开户银行**
- bank_number \[\(必\)\] **银行账号**
- is_urgen \[\(必\)\] **是否加急[0:不加急(default),1:加急]**
- remark \[\(必\)\] **发票备注**
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response
```
{
  "flag": 0,
  "message": "开票成功"
}

or

{
  "flag": 1,
  "message": "开票失败"
}
```