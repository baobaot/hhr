## 发票开具

### 查询可开票额度

API
```
api/1/invoice/invoice_amount
```
Method
- post

Request
- object_type \[\(必\)\] **\[1: 合伙人给掌柜开票额度,2: 合伙人给自己开票额度,默认为1\]**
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

### 已开发票列表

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
        "id": "45",
        "user_id": "45123",
        "object_type": "1",
        "company_name": "北京",
        "price_sum": "2000.00",
        "type": "1",
        "taxpayer_number": "95898",
        "billing_address": "您破一切",
        "billing_phone": "8697",
        "bank_name": "农行",
        "bank_number": "9677",
        "recipient_name": "你破哦亲",
        "recipient_phone": "6897",
        "recipient_area": "北京",
        "recipient_address": "十里堡",
        "change_amount_log": "",
        "remark": "没有信息",
        "reject_remark": null,
        "add_time": "2016-09-07 11:24:45",
        "update_time": "2016-09-07 11:24:45",
        "status": "1",
        "is_enable": "1"
      },
      
      ...
    ],
    "pages": {
      "page_no": "1",
      "pages": 1
    }
  }
}
```
### 发票详情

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
      "id": "19",
      "user_id": "45123",
      "object_type": "1",
      "company_name": "我相信",
      "price_sum": "240.00",
      "type": "0",
      "taxpayer_number": "",
      "billing_address": "",
      "billing_phone": "",
      "bank_name": "",
      "bank_number": "",
      "recipient_name": "哦这",
      "recipient_phone": "889",
      "recipient_area": "哦王健人",
      "recipient_address": "哦哦",
      "change_amount_log": "'{\"2016-09\":240}'",
      "remark": "",
      "reject_remark": null,
      "add_time": "2016-09-05 15:12:32",
      "update_time": "2016-09-05 23:17:57",
      "status": "2", //1：待开票，2：已开票
      "is_enable": "1",
      "order_total": "2",
      "mailed_time": "2016-09-05 04:17:00"
    }
  }
}
```

### 根据发票的ID查询该发票下的所有订单的详情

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
        "order_time": "0000-00-00 00:00:00",
        "price": "240.00",
        "title": "噶哈",
        "order_no": "201602241178"
      },
      
      ...
    ]
  }
}
```

### 给订单开具发票

API
```
api/1/invoice/make_invoice
```
Method
- post

Request
- order_ids \[\(必\)\] **订单ID集合,json格式: [1,2,3]**
- company_name \[\(必\)\] **公司抬头**
- price_sum \[\(必\)\] **发票金额**
- type \[\(必\)\] **发票类型\[0:普通(default),1:专用\]**
- recipient_name \[\(必\)\] **收件人**
- recipient_phone \[\(必\)\] **收件人手机号**
- recipient_area \[\(必\)\] **收件人地区**
- recipient_address \[\(必\)\] **邮寄地址**
- taxpayer_number \[\(必\)\] **纳税人识别号**
- billing_address \[\(必\)\] **开票地址**
- billing_phone \[\(必\)\] **开票电话**
- bank_name \[\(必\)\] **开户银行**
- bank_number \[\(必\)\] **银行账号**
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

### 发票模版列表

API
```
api/1/invoice/invoice_template_list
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
    "list": [
      {
        "id": "2",
        "user_id": "45123",
        "salt": "5da7b007b95da99c08b532e8368da982",
        "company_name": "北京赚他一千亿科技有限公司",
        "type": "0",
        "taxpayer_number": "",
        "billing_address": "",
        "billing_phone": "",
        "bank_name": "",
        "bank_number": "",
        "recipient_name": "旺财",
        "recipient_phone": "18511280834",
        "recipient_area": "51号星球",
        "recipient_address": "银河系环太阳轨道",
        "status": "1",
        "add_time": "2016-09-18 13:00:00",
        "update_time": "2016-09-18 13:00:00"
      },
      {
        "id": "1",
        "user_id": "45123",
        "salt": "729f4c9b7e7b84d1719d15fb6f4a2c45",
        "company_name": "北京抱抱堂科技有限公司",
        "type": "1",
        "taxpayer_number": "9837459834759",
        "billing_address": "科技寺创业空间",
        "billing_phone": "13121863219",
        "bank_name": "中国银行",
        "bank_number": "34593856904860977809",
        "recipient_name": "喵喵",
        "recipient_phone": "15010473118",
        "recipient_area": "北京市经济开发区",
        "recipient_address": "十里河16号",
        "status": "1",
        "add_time": "2016-09-18 06:00:00",
        "update_time": "2016-09-18 06:00:00"
      }
    ],
    "pages": {
      "page_no": "1",
      "pages": 1
    }
  }
}
```
### 删除发票模版

API
```
api/1/invoice/delete_invoice_template
```
Method
- post

Request
- template_ids \[\(必\)\] **模版ID集合,如:[1,2]**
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