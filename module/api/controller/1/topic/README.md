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
        "id": "9", //任务ID
        "name": "随便贴海报", //任务名称
        "start_date": "2016-08-18", //开始时间
        "end_date": "2016-10-01", //结束时间
        "info": "这是个图片上传任务", //任务简介
        "remaining": 33 //活动剩余天数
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
        "id": "5", //id
        "job_id": "9", //任务id
        "parent_id": "45123", //合伙人id
        "parent_name": "哦孙舟子", //合伙人姓名
        "uploader_id": "45123", //上传者id
        "uploader_name": "哦孙舟子", //上传者姓名
        "store_id": "35", //门店id
        "pics": [ //图片列表
          "http://dev.app.baobaot.com/static/upload/2016/08/26/1472205366496.png", //图片地址, 可直接显示
          ...
        ],
        "upload_time": "2016-08-26 17:56:06", //上传时间
        "status": "0", //状态, 0:待审核, 1:已通过, 2:驳回
        "extra": "", //上传备注
        "reject_reason": "", //驳回原因
        "title": "二发店", //门店标题
        "title_branch": "A", //门店后缀
        "job_name": "随便贴海报", //任务名称
        "pic_num": 1 //图片数量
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
    - 示例: [{"img":"\/2016\/08\/31\/14726307147966.png","path":"http:\/\/1.dev.app.baobaot.com\/static\/upload\ ...
- extra {string} [(必)(密)] 图片列表 JSON

Response

```json
{
  "flag": 0,
  "message": "success"
}
```