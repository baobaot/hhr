## 抱抱币&余额&积分

### 抱抱币流水列表

API
```
api/1/device/store_device_list
```
Method
- post

Request
- store_id \[\(必\)\(密\)\] **店铺id**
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
    "device_list": [
      {
        "id": "3",
        "type": "MX",
        "dev_id": "19873",
        "add_time": "2016-10-14 12:38:11",
        "type_name": "二代保温箱",
        "device_code": "MX3339986808"
      },
      {
        "id": "2",
        "type": "MX",
        "dev_id": "39454",
        "add_time": "2016-10-14 12:38:00",
        "type_name": "二代保温箱",
        "device_code": "MX2286074808"
      },
      {
        "id": "1",
        "type": "FX",
        "dev_id": "39428",
        "add_time": "2016-10-14 12:15:59",
        "type_name": "四代保温箱",
        "device_code": "FX8231279887"
      }
    ],
    "device_count": "3"
  }
}
```