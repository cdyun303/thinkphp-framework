<?php
// cdyun 扩展插件配置

return [
    //  模板配置
    'template' => [
        //  主题路径
        'theme_path' => 'theme/',
        //  后台主题
        'admin_theme' => 'admin_default',
        //  前端默认主题
        'portal_theme' => 'default',
    ],
    //  响应信息
    'response' => [
        //  返回码
        'code' => [
            //  成功返回码
            'success' => (int)env('code.success_code', 0),
            //  失败返回码
            'error' => (int)env('code.error_code', -1),
        ],
        //  响应分页字段配置
        'page' => [
            //  数据字段(默认值：items)
            'data_field' => 'items',
            //  总数字段(默认值：total)
            'total_field' => 'total',
        ],
        //  是否开启加密
        'enable' => false,
        //  不需要加密的url，上传URL不需要加密
        'url' => ['/web_api/core/ocr/scan', '/web_api/core/upload/direct'],
        //  RSA私钥
        'rsa_private' => '',
    ],
    //  跨域配置，只支持全局中间件
    'cross' => [
        //  是否多应用模式，默认是
        'multi_app' => true,
        //  应用跨域配置默认值
        'default' => [
            'allow_origin' => '*', // 白名单，多个域名用逗号隔开，*表示允许所有域名
            'allow_methods' => 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
            'allow_headers' => 'Authorization, Content-Type, If-Match, If-Modified-Since, If-None-Match, If-Unmodified-Since, X-CSRF-TOKEN, X-Requested-With',
            'max_age' => 3600,
            'allow_credentials' => 'true', // 必须为字符串类型，否则无效
        ],
        //  其他应用跨域配置(多应用模式下生效)
        'admin' => [
            'allow_origin' => '*',
            'max_age' => 7200,
        ],
    ],
    //  缓存配置
    'cache' => [
        //  全局缓存标签
        'tag' => 'sys',
        //  缓存有效期，默认4小时
        'expire' => 14400,
    ],
    // 上传配置
    'filesystem' => [
        'default' => 'local',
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
            //本地上传配置
            'local' => [
                // 磁盘存储绝对路径
                'root' => app()->getRootPath() . 'public',
                // 外部URL路径
                'url' => '/',
                // 存储桶名称
                'bucket' => 'bucket',
                // 可见性
                'visibility' => 'public',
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
    ],
];
