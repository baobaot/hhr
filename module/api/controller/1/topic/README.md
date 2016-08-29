## 海报上传任务专题

### 获取任务列表

API

```
api/1/topic/get_job_list
```

Method

- POST

Request

- token [(必)(密)]

Response

```json
{
  "flag": 0,
  "message": "success",
  "response": {
    "job_list": [
      {
        id: "8", //任务ID
        name: "大话西游", //任务名称
        status: "1", //状态
        add_time: "2016-08-24 15:49:41", //添加时间
        update_time: "2016-08-25 13:50:08", //最后更新时间
        info: "这是个图片上传任务" //任务简介
      },
      
      ...
    ]
  }
}
```

### 获取门店列表

API

```
api/1/topic/get_store_list
```

Method

- POST

Request

- token [(必)(密)]

Response

```json
{
  "flag": 0,
  "message": "success",
  "response": {
    "user_store_list": [ //总店列表
      {
        "id": "25", //总店ID
        "title": "二发店", //总店名称
        "store_num": "10", //旗下门店数量
        "store_list": [ //旗下门店列表
          {
            "id": "27", //门店ID
            "title": "二发店", //门店名称
            "title_branch": "沙河口区" //门店后缀
          }
          
          ...  
        ]
      },
      
      ...
    ]
  }
}
```


### 获取任务状态

API

```
api/1/topic/get_job_comply_info
```

Method

- POST

Request

- token {string} [(必)(密)]
- job_id {string} [(必)(密)] 任务ID

Response

```json
{
  "flag": 0,
  "message": "success",
  "response": {
    "total": "4", //总数
    "passed": "0", //审核通过数
    "store_comply_list": [ //门店上传列表
      {
        "title": "二发店", //门店名称
        "title_branch": "A", //门店后缀
        "job_id": 10, //任务ID
        "job_name": "随便贴海报" //任务名称
      },
      
      ...
    ]
  }
}
```

### 提交任务图片

API

```
api/1/topic/submit_job_comply
```

Method

- POST

Request

- token {string} [(必)(密)]
- store_id {string} [(必)(密)] 门店ID
- job_id {string} [(必)(密)] 任务ID
- pics {string} [(必)(密)] 图片列表 JSON

Response

```json
{
  "flag": 0,
  "message": "success"
}
```