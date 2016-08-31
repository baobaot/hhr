# 合伙人可开票订单接口
API
```
api/1/dealers/make_invoice_order_list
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
    "data": {
      "list": [
        {
          "id": "800",
          "deliver_time": "2016-07-12 11:50:41",
          "price": "2283.40",
          "title": "电影院",
          "order_no": "201607071800"
        },
        {
          "id": "1123",
          "deliver_time": "2016-08-19 12:29:19",
          "price": "300.00",
          "title": "二奸影院",
          "order_no": "2016081911123"
        }
      ],
      "date": "07月1日"
    }
  }
}
```
