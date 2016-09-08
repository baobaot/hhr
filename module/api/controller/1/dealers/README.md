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
      "list": [
        {
          "order_list": [
            {
              "id": "1015",
              "deliver_time": "2016-08-04 18:22:55",
              "price": "2000.00",
              "store_id": "307",
              "title": "三里屯电影院",
              "order_no": "2016080411015",
              "is_select": "0"
            },
            {
              "id": "1017",
              "deliver_time": "2016-08-04 18:24:38",
              "price": "300.00",
              "store_id": "307",
              "title": "三里屯电影院",
              "order_no": "2016080411017",
              "is_select": "0"
            },
            {
              "id": "1020",
              "deliver_time": "2016-08-04 18:43:28",
              "price": "120.00",
              "store_id": "307",
              "title": "三里屯电影院",
              "order_no": "2016080411020",
              "is_select": "0"
            },
            {
              "id": "1021",
              "deliver_time": "2016-08-04 18:55:45",
              "price": "120.00",
              "store_id": "307",
              "title": "三里屯电影院",
              "order_no": "2016080411021",
              "is_select": "0"
            },
            {
              "id": "1022",
              "deliver_time": "2016-08-04 19:08:07",
              "price": "8540.00",
              "store_id": "307",
              "title": "三里屯电影院",
              "order_no": "2016080411022",
              "is_select": "0"
            }
          ],
          "title": "三里屯电影院"
        },
        {
          "order_list": [
            {
              "id": "1027",
              "deliver_time": "2016-08-04 19:13:56",
              "price": "60.00",
              "store_id": "312",
              "title": "电影院",
              "order_no": "2016080411027",
              "is_select": "0"
            }
          ],
          "title": "电影院"
        }
      ],
      "date": "08月1日"
    }
  }
}
```
