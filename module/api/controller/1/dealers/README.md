# 合伙人可开票订单接口
API
```
api/1/dealers/make_invoice_order_list
```
Method
- post

Request
- token \[\(必\)\(密\)\]
- classification **按订单还是按门店(1:订单,2:门店),默认为1**
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response
```
按订单

{
  "flag": 0,
  "message": "success",
  "response": {
    "data": {
      "list": [
        {
          "id": "800",
          "deliver_time": "2016-08-12 11:50:41",
          "price": "2283.40",
          "store_id": "307",
          "title": "电影院",
          "order_no": "201607071800",
          "is_select": "0"
        },
        {
          "id": "1123",
          "deliver_time": "2016-09-01 12:29:19",
          "price": "300.00",
          "store_id": "379",
          "title": "二奸影院",
          "order_no": "2016081911123",
          "is_select": "0"
        }
      ],
      "date": "08月1日"
    }
  }
}

按门店
{
  "flag": 0,
  "message": "success",
  "response": {
    "data": {
      "list": {
        "307": {
          "order_list": [
            {
              "id": "800",
              "deliver_time": "2016-08-12 11:50:41",
              "price": "2283.40",
              "store_id": "307",
              "title": "电影院",
              "order_no": "201607071800",
              "is_select": "0"
            }
          ],
          "title": "电影院"
        },
        "379": {
          "order_list": [
            {
              "id": "1123",
              "deliver_time": "2016-08-19 12:29:19",
              "price": "300.00",
              "store_id": "379",
              "title": "二奸影院",
              "order_no": "2016081911123",
              "is_select": "0"
            },
            {
              "id": "1126",
              "deliver_time": "2016-08-19 17:51:19",
              "price": "300.00",
              "store_id": "379",
              "title": "二奸影院",
              "order_no": "2016081911126",
              "is_select": "0"
            }
          ],
          "title": "二奸影院"
        }
      },
      "date": "08月1日"
    }
  }
}
```
