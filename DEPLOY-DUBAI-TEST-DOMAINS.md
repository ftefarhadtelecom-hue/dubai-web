# গাড়ি কেনার সাইটগুলোর cPanel সেটআপ

প্রতিটি ZIP-এর ফাইল সম্পূর্ণভাবে সংশ্লিষ্ট ডোমেনের Document Root-এ এক্সট্র্যাক্ট করুন। index.php এবং .htaccess যেন সেই ফোল্ডারের সরাসরি ভেতরে থাকে।

| ডোমেন | ডিজাইন |
|---|---|
| dubaitest1.farhadcomputer.xyz | Teal showroom |
| dubaitest2.farhadcomputer.xyz | Sand and copper |
| dubaitest3.farhadcomputer.xyz | Midnight violet |
| dubaitest4.farhadcomputer.xyz | Cobalt daylight |
| dubaitest5.farhadcomputer.xyz | Terracotta dusk |
| damagedcaruae.com | Teal showroom |

## একই ডাটাবেস

1. একটি যৌথ MySQL বা MariaDB ডেমো ডাটাবেসে মূল main ব্রাঞ্চের [farhadco_uae.sql](https://github.com/ftefarhadtelecom-hue/dubai-web/blob/main/farhadco_uae.sql) একবার ইমপোর্ট করুন। একই স্কিমা আগে থেকেই থাকলে আবার ইমপোর্ট করবেন না।
2. ডোমেনগুলোর Document Root যদি একই parent ফোল্ডারে থাকে, সেই parent-এর মধ্যে dubai-designs-private/demo-db.php তৈরি করুন। যেমন Document Root /home/account/dubaitest1.farhadcomputer.xyz হলে private ফাইলটির ঠিকানা /home/account/dubai-designs-private/demo-db.php। Document Root আলাদা parent-এ থাকলে প্রতিটি parent-এ একই ডাটাবেসের তথ্য দিয়ে private ফাইলটি রাখুন।
3. নিচের নমুনায় হোস্টিংয়ের ডাটাবেসের তথ্য বসান। সব ডোমেনে একই db_name, ব্যবহারকারী, পাসওয়ার্ড ও link_secret দিন।

~~~php
<?php
return [
    'enabled' => true,
    'db_host' => 'localhost',
    'db_name' => 'shared_vehicle_demo',
    'db_user' => 'database_user',
    'db_password' => 'database_password',
    'link_secret' => 'replace_with_a_random_secret_at_least_32_characters_long',
];
~~~

প্রতিটি ডোমেনের নিজস্ব ডিজাইন, canonical URL ও সোশ্যাল ছবির URL নির্ধারিত আছে। ডাটাবেস চালু হলে অনুরোধ leads টেবিলে এবং গাড়ির ছবি photos টেবিলে জমা হয়। রেকর্ডে ডোমেন ও ডিজাইনের নামও থাকে। ডেমোতে ইমেইল বা নোটিফিকেশন কিউ চালু হয় না। private কনফিগ না থাকলে ফর্ম পরীক্ষামূলক কনফার্মেশন দেখায় এবং তথ্য সংরক্ষণ করে না।

সাইটগুলো চালানোর জন্য cPanel-এ সংশ্লিষ্ট ডোমেনের DNS, HTTPS এবং PHP চালু থাকতে হবে।

`damagedcaruae.com`-এর পাবলিক পেজগুলো সার্চ ইঞ্জিনের জন্য খোলা আছে। `/sitemap.xml` স্বয়ংক্রিয়ভাবে তৈরি হয় এবং `/robots.txt`-এ এর ঠিকানা দেওয়া আছে।
