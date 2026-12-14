# পাঁচটি গাড়ির ডেমোর যৌথ ডাটাবেস

প্রতিটি ZIP আলাদা PHP document root-এ এক্সট্র্যাক্ট করা যাবে। ডিফল্টভাবে ফর্ম তথ্য যাচাই করে কনফার্মেশন দেখায়। এ অবস্থায় ডাটাবেস প্রয়োজন হয় না।

পাঁচটি ডেমোর নমুনা ফর্ম একই জায়গায় সংরক্ষণ করতে একটি আলাদা MySQL বা MariaDB ডেমো ডাটাবেস ব্যবহার করুন।

1. খালি ডেমো ডাটাবেসে মূল main ব্রাঞ্চের [farhadco_uae.sql](https://github.com/ftefarhadtelecom-hue/dubai-web/blob/main/farhadco_uae.sql) একবার ইমপোর্ট করুন। একই টেবিল আগে থেকেই থাকলে পুনরায় ইমপোর্টের প্রয়োজন নেই।
2. সাইটের document root-এর পাশের dubai-designs-private ফোল্ডারে demo-db.php রাখুন। যেমন, document root /home/account/demo-one হলে ফাইলের ঠিকানা /home/account/dubai-designs-private/demo-db.php।

~~~php
<?php
return [
    'enabled' => true,
    'db_host' => 'localhost',
    'db_port' => 3306,
    'db_name' => 'shared_vehicle_demo',
    'db_user' => 'replace_with_database_user',
    'db_password' => 'replace_with_database_password',
    'link_secret' => 'replace_with_a_random_secret_at_least_32_characters_long',
];
~~~

একই হোস্টের পাশাপাশি document root-গুলোর জন্য একই private config ফাইল ব্যবহার করা যায়। আলাদা হোস্টে থাকলে প্রতিটি হোস্টের private config-এ একই ডাটাবেসের তথ্য দিন। ডাটাবেস ব্যবহারকারীর leads, photos ও rate_limits টেবিলে অ্যাপের প্রয়োজনীয় পড়া ও লেখার অনুমতি থাকতে হবে।

কানেকশন চালু হলে ডিজাইনের নাম leads.details-এ এবং গাড়ির ছবি photos টেবিলে জমা হয়। কোনো ইমেইল বা নোটিফিকেশন কিউ হয় না। শুধু নমুনা তথ্য ও ছবি ব্যবহার করুন। ডাটাবেসে সংরক্ষণ বন্ধ করতে private config-এ enabled-এর মান false করুন।
