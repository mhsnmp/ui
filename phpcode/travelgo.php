<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتایج فرم</title>
    <link rel="stylesheet" href="style.css"> <!-- لینک به فایل CSS -->
<style>
  body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }
</style>
</head>
<body>
    <h1>نتایج فرم</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // دریافت مقادیر از فرم
        $city = htmlspecialchars($_POST['city']);
        $attraction = htmlspecialchars($_POST['attraction']);
        $taste = htmlspecialchars($_POST['taste']);
        $disability = htmlspecialchars($_POST['disability']);
        $transport = htmlspecialchars($_POST['transport']);

        // ایجاد جمله درخواستی
        $sentence = "برایم یک برنامه بنویس که از $attraction شهر $city در زمان $time بازدید کنم ";
        if ($disability == "yes") {
            $sentence .= "<br><strong> در نظر داشته باش من دارای معلولیت می باشم</strong>";
        }
        $sentence .= "<br> و با $transport می خواهم بازدید خود را انجام بدهم. یک لیست از برنامه گردشگری برایم درست کن که بروم و برای هر کدام
          یک خط توضیح آن و  توضیح در مورد سوال من نده
        ";

        //  نمایش جمله درخواستی
        // echo "<p>درخواست شما:</p>";
        // echo "<p>" . $sentence . "</p>";

        // ارسال درخواست به Gemini API
        $api_key = 'AIzaSyBsVelz9a02EyVAwXk8CzJZWMhhsihBHiM'; //api key
        $api_url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=$api_key"; // آدرس API Gemini

        // داده‌های درخواست
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $sentence] // جمله درخواستی
                    ]
                ]
            ]
        ];

        // استفاده از cURL برای ارسال درخواست
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        // اجرای درخواست و دریافت پاسخ
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // بررسی پاسخ API
        if ($http_code == 200) {
            // تبدیل پاسخ JSON به آرایه
            $response_data = json_decode($response, true);

            // بررسی ساختار پاسخ JSON
            if (isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
                $answer = $response_data['candidates'][0]['content']['parts'][0]['text'];
                
                echo "<pre>" . htmlspecialchars($answer) . "</pre>";
            } else {
                echo "<p>خطا: ساختار پاسخ JSON نامعتبر است.</p>";
                echo "<pre>" . print_r($response_data, true) . "</pre>";
            }
        } else {
            echo "<p>خطا در ارتباط با Gemini. کد خطا: $http_code</p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
    } else {
        echo "<p>خطا: فرم ارسال نشده است.</p>";
    }
    ?>
    <br>
    <a href="travel.html">بازگشت به فرم</a>
</body>
</html>