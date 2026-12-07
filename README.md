# Thinkphp8.0项目多应用结构开发脚手架

> Thinkphp8.0项目多应用结构开发脚手架是一个基于Thinkphp8.0框架的快速开发模板，专为数据处理类项目设计。它提供了一套完整的项目结构和常用功能，帮助开发者快速构建高性能的PHP应用。

## 安装步骤

**安装项目**

```bash
composer create-project cdyun/thinkphp-framework tp8
```

**安装依赖**

```bash
cd tp8

composer update
```

**安装常用组件（可选）**

```bash
# 请求响应Response扩展、支持加密解密（已安装）
composer require cdyun/thinkphp-response

# 缓存Cache扩展（已安装）
composer require cdyun/thinkphp-cache

# 文件系统扩展支持上传功能（已安装），Local、Oss、Cos、Qiniu、Aws S3
composer require cdyun/thinkphp-filesystem

# Swagger扩展
composer require cdyun/thinkphp-swagger

# PHP8.1+ 通用工具包
composer require cdyun/php-tool

# 视图
composer require topthink/think-view

# 验证码
composer require topthink/think-captcha

# 邮件
composer require symfony/mailer

# 限流器
composer require topthink/think-throttle
```

**配置环境**

复制 `.example.env` 文件为 `.env` 并修改配置：

```bash
# 编辑 .env 文件，设置数据库连接等信息
cp .example.env .env
```

## 文件系统扩展 - cdyun/thinkphp-filesystem
如果需要使用国内的厂商的文件存储服务，需要先再安装相关适配器。

#### 1、常用适配器

- 阿里云 OSS 适配器(php8.X)

```
composer require "iidestiny/flysystem-oss:^4"
```

- S3 适配器

```
composer require "league/flysystem-aws-s3-v3:^3.0"
```

- 七牛云适配器(php8.X)

```
composer require "overtrue/flysystem-qiniu:^3.0"
```

- 腾讯云 COS 适配器(php8.x)

```
composer require "overtrue/flysystem-cos:^5.0"
```

#### 2、配置文件config/cdyun.php
```PHP
<?php

return [
    //  其他cdyun扩展插件配置
    ...
    // 上传配置
    'upload' => [
        //上传文件大小100*1024KB
        'fileSize' => 204800,
        //上传图片大小
        'imgSize' => 1024,
        //上传文件后缀类型
        'fileExt' => 'svg,bmp,gif,jpg,jpeg,png,webp,doc,docx,txt,pdf,xls,xlsx,ppt,pptx,mp4,flv,mp3,wma,wav,zip,rar,7z,gz,wps,md,pem,crt,exe,apk',
        //上传图片类型
        'imgExt' => 'gif,jpg,jpeg,png,webp',
        //上传路径,默认为file
        'path' => 'file',
        //驱动模式配置信息
        'stores' => [
            //本地上传配置(必须)
            'local' => [
                'root' => '', // 本地存储目录
                'domain' => '', // 本地Domain
                'bucket' => '', // 本地存储桶名
            ],
            //七牛云上传配置(必须)
            'qiniu' => [
                'access_key' => '', // 七牛云AccessKey
                'secret_key' => '', // 七牛云SecretKey
                'bucket' => '', // 七牛云存储桶名
                'domain' => '', // 七牛云Domain
            ],
            //oss上传配置(必须)
            'oss' => [
                'aki' => '', // 阿里云存储AccessKeyId
                'aks' => '', // 阿里云存储AccessKeySecret
                'endpoint' => '', // 阿里云存储Endpoint
                'bucket' => '', // 阿里云存储Bucket
                'domain' => '', // 阿里云存储Domain/域名/CDN
            ],
            //cos上传配置(必须)
            'cos' => [
                'app_id' => '', // 腾讯云应用ID
                'secret_id' => '', // 腾讯云SecretID
                'secret_key' => '', // 腾讯云SecretKey
                'region' => '', // 腾讯云区域
                'bucket' => '', // 腾讯云存储桶名
                'domain' => '', // 腾讯云Domain/域名/CDN
            ],
            //aws s3上传配置(必须)
            'aws' => [
                'aki' => '', // AWS S3 AccessKeyId ID
                'sak' => '', // AWS S3 Secret Access Key
                'version' => '', // AWS S3 版本
                'region' => '', // AWS S3 区域
                'bucket' => '', // AWS S3 存储桶名
                'domain' => '', // AWS S3 Domain/域名/CDN
            ],
        ]
    ]
];
```

## 目录结构

```
tp8/                                      部署目录
├── app                                   多应用目录
│   ├── v1                                V1应用
│   │   ├── controller                    控制器目录
│   │   │   └── V1BaseController.php      V1应用基础控制器
│   │   ├── model                         模型目录
│   │   ├── route                         路由目录
│   │   ├── listener                      事件监听目录
│   │   ├── view                          视图目录
│   │   └── ...                           其他目录或文件
│   │
│   ├── v2                                V2应用多模块
│   │   ├── controller                    控制器目录
│   │   │   ├── core                      Core模块
│   │   │   ├── ...                       其他模块
│   │   │   └── V2BaseController.php      V2应用基础控制器
│   │   ├── model                         模型目录
│   │   ├── route                         路由目录
│   │   │   └── v2.php                    路由（注意配置多模块路由）
│   │   ├── listener                      事件监听目录
│   │   ├── view                          视图目录
│   │   └── ...                           其他目录或文件
│   │
│   ├── common.php                        全局公共函数文件
│   ├── event.php                         全局事件定义文件
│   ├── middleware.php                    全局中间件定义文件
│   ├── provider.php                      服务提供器配置
│   └── service.php                       系统服务定义文件
│
├── config                                全局配置目录
│   ├── app.php                           应用配置
│   ├── cache.php                         缓存配置
│   ├── cdyun.php                         cdyun扩展插件配置
│   ├── console.php                       控制台配置
│   ├── cookie.php                        Cookie配置
│   ├── database.php                      数据库配置
│   ├── filesystem.php                    文件系统配置
│   ├── lang.php                          多语言配置
│   ├── log.php                           日志配置
│   ├── middleware.php                    中间件配置
│   ├── route.php                         URL和路由配置
│   ├── session.php                       Session配置
│   ├── swagger.php                       Swagger配置（Swagger扩展）
│   ├── trace.php                         Trace配置
│   └── view.php                          视图配置
│
├── public                                静态资源目录
│  ├─index.php                            入口文件
│  ├─router.php                           快速测试文件
│  └─.htaccess                            用于apache的重写
│
├── runtime                               应用的运行时目录，需要可写权限
├── vendor                                composer安装的第三方类库目录
├── support                               全局类库目录
│   ├── base                              基础类目录
│   │   ├── BaseController.php            基础控制器类
│   │   ├── BaseModel.php                 基础模型类
│   │   └── BaseValidate.php              基础验证类
│   │
│   ├── exception                         异常类目录
│   │   └── AppException.php              自定义异常类
│   │  
│   ├── middleware                        中间件类目录
│   │   └── BrowseCheckMiddleware.php     浏览器类型中间件
│   │  
│   ├── listener                          事件监听类目录
│   │  
│   ├── ...                               其他全局类库目录
│   │  
│   ├── AppService.php                    应用服务类文件
│   ├── ExceptionHandle.php               异常处理类文件
│   └── Request.php                       请求类文件
│
├── .example.env                          环境变量示例文件
├── fix_perms.sh                          一键修改项目文件夹及文件权限脚本
├── LICENSE                               MIT开源协议文件
├── README.md                             README.md
├── composer.json                         项目依赖配置文件
└── think.php                             命令行入口文件
```

## 环境要求

- PHP >= 8.0.0
- Composer >= 2.0

## 许可证

MIT License
