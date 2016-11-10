## 地区相关接口

### 获取所有省份

API
```
api/1/area/get_provinces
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
  "response": [
    {
      "id": "2",
      "area": "北京",
      "area_code": "110000"
    },
    {
      "id": "20",
      "area": "天津",
      "area_code": "120000"
    },
    {
      "id": "38",
      "area": "河北省",
      "area_code": "130000"
    },
    {
      "id": "221",
      "area": "山西省",
      "area_code": "140000"
    },
    {
      "id": "352",
      "area": "内蒙古自治区",
      "area_code": "150000"
    },
    {
      "id": "467",
      "area": "辽宁省",
      "area_code": "210000"
    },
    {
      "id": "586",
      "area": "吉林省",
      "area_code": "220000"
    },
    {
      "id": "656",
      "area": "黑龙江省",
      "area_code": "230000"
    },
    {
      "id": "802",
      "area": "上海",
      "area_code": "310000"
    },
    {
      "id": "821",
      "area": "江苏省",
      "area_code": "320000"
    },
    {
      "id": "934",
      "area": "浙江省",
      "area_code": "330000"
    },
    {
      "id": "1047",
      "area": "安徽省",
      "area_code": "340000"
    },
    {
      "id": "1169",
      "area": "福建省",
      "area_code": "350000"
    },
    {
      "id": "1264",
      "area": "江西省",
      "area_code": "360000"
    },
    {
      "id": "1376",
      "area": "山东省",
      "area_code": "370000"
    },
    {
      "id": "1533",
      "area": "河南省",
      "area_code": "410000"
    },
    {
      "id": "1710",
      "area": "湖北省",
      "area_code": "420000"
    },
    {
      "id": "1828",
      "area": "湖南省",
      "area_code": "430000"
    },
    {
      "id": "1965",
      "area": "广东省",
      "area_code": "440000"
    },
    {
      "id": "2163",
      "area": "广西壮族自治区",
      "area_code": "450000"
    },
    {
      "id": "2292",
      "area": "海南省",
      "area_code": "460000"
    },
    {
      "id": "2324",
      "area": "重庆",
      "area_code": "500000"
    },
    {
      "id": "2368",
      "area": "四川省",
      "area_code": "510000"
    },
    {
      "id": "2573",
      "area": "贵州省",
      "area_code": "520000"
    },
    {
      "id": "2671",
      "area": "云南省",
      "area_code": "530000"
    },
    {
      "id": "2817",
      "area": "西藏自治区",
      "area_code": "540000"
    },
    {
      "id": "2899",
      "area": "陕西省",
      "area_code": "610000"
    },
    {
      "id": "3023",
      "area": "甘肃省",
      "area_code": "620000"
    },
    {
      "id": "3127",
      "area": "青海省",
      "area_code": "630000"
    },
    {
      "id": "3179",
      "area": "宁夏回族自治区",
      "area_code": "640000"
    },
    {
      "id": "3207",
      "area": "新疆维吾尔自治区",
      "area_code": "650000"
    },
    {
      "id": "3326",
      "area": "台湾",
      "area_code": "710000"
    },
    {
      "id": "3717",
      "area": "香港特别行政区",
      "area_code": "810000"
    },
    {
      "id": "3739",
      "area": "澳门特别行政区",
      "area_code": "820000"
    }
  ]
}
```

### 根据省份获取所有城市

API
```
api/1/area/get_citys_by_province
```
Method
- post

Request
- area_code \[\(必\)\(密\)\]
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response

```
{
  "flag": 0,
  "message": "success",
  "response": [
    {
      "id": "39",
      "area": "石家庄市",
      "area_code": "130100"
    },
    {
      "id": "62",
      "area": "唐山市",
      "area_code": "130200"
    },
    {
      "id": "77",
      "area": "秦皇岛市",
      "area_code": "130300"
    },
    {
      "id": "85",
      "area": "邯郸市",
      "area_code": "130400"
    },
    {
      "id": "105",
      "area": "邢台市",
      "area_code": "130500"
    },
    {
      "id": "125",
      "area": "保定市",
      "area_code": "130600"
    },
    {
      "id": "151",
      "area": "张家口市",
      "area_code": "130700"
    },
    {
      "id": "169",
      "area": "承德市",
      "area_code": "130800"
    },
    {
      "id": "181",
      "area": "沧州市",
      "area_code": "130900"
    },
    {
      "id": "198",
      "area": "廊坊市",
      "area_code": "131000"
    },
    {
      "id": "209",
      "area": "衡水市",
      "area_code": "131100"
    }
  ]
}
```

### 根据城市获取所有区县

API
```
api/1/area/get_countys_by_city
```
Method
- post

Request
- area_code \[\(必\)\(密\)\]
- token \[\(必\)\(密\)\]
- time \[\(必\)\]
- source \[\(必\)\]
- sign \[\(必\)\]

Response

```
{
  "flag": 0,
  "message": "success",
  "response": [
    {
      "id": "40",
      "area": "长安区",
      "area_code": "130102"
    },
    {
      "id": "41",
      "area": "桥西区",
      "area_code": "130104"
    },
    {
      "id": "42",
      "area": "新华区",
      "area_code": "130105"
    },
    {
      "id": "43",
      "area": "井陉矿区",
      "area_code": "130107"
    },
    {
      "id": "44",
      "area": "裕华区",
      "area_code": "130108"
    },
    {
      "id": "45",
      "area": "藁城区",
      "area_code": "130109"
    },
    {
      "id": "46",
      "area": "鹿泉区",
      "area_code": "130110"
    },
    {
      "id": "47",
      "area": "栾城区",
      "area_code": "130111"
    },
    {
      "id": "48",
      "area": "井陉县",
      "area_code": "130121"
    },
    {
      "id": "49",
      "area": "正定县",
      "area_code": "130123"
    },
    {
      "id": "50",
      "area": "行唐县",
      "area_code": "130125"
    },
    {
      "id": "51",
      "area": "灵寿县",
      "area_code": "130126"
    },
    {
      "id": "52",
      "area": "高邑县",
      "area_code": "130127"
    },
    {
      "id": "53",
      "area": "深泽县",
      "area_code": "130128"
    },
    {
      "id": "54",
      "area": "赞皇县",
      "area_code": "130129"
    },
    {
      "id": "55",
      "area": "无极县",
      "area_code": "130130"
    },
    {
      "id": "56",
      "area": "平山县",
      "area_code": "130131"
    },
    {
      "id": "57",
      "area": "元氏县",
      "area_code": "130132"
    },
    {
      "id": "58",
      "area": "赵县",
      "area_code": "130133"
    },
    {
      "id": "59",
      "area": "辛集市",
      "area_code": "130181"
    },
    {
      "id": "60",
      "area": "晋州市",
      "area_code": "130183"
    },
    {
      "id": "61",
      "area": "新乐市",
      "area_code": "130184"
    }
  ]
}
```
