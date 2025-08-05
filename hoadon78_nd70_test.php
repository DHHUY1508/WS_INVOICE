<?php
// URL của WebService SOAP
$wsdl = "https://vtttest-tt78admindemo.vnpt-invoice.com.vn/publishservice.asmx?WSDL";

try {
    // Tạo đối tượng SoapClient
    $client = new SoapClient($wsdl, [
        'trace' => 1,
        'exceptions' => true,
        'cache_wsdl' => WSDL_CACHE_NONE,
        'soap_version' => SOAP_1_2, // Thử SOAP_1_2 hoặc SOAP_1_1
    ]);

    // Lấy danh sách các phương thức từ WSDL
    $functions = $client->__getFunctions();
} catch (SoapFault $fault) {
    // Xử lý lỗi nếu không kết nối được
    echo "<h2>Lỗi khi kết nối WebService:</h2>";
    echo "Fault code: " . $fault->faultcode . "<br>";
    echo "Fault string: " . $fault->faultstring . "<br>";
    exit;
} catch (Exception $e) {
    echo "<h2>Lỗi khác:</h2>";
    echo $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAP Methods Combobox</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
        }
        select, input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        button {
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Chọn phương thức SOAP</h2>
        <form method="post" action="">
            <label for="soap_method">Chọn phương thức:</label>
            <select name="soap_method" id="soap_method" required>
                <option value="">-- Chọn một phương thức --</option>
                <?php
                // Hiển thị các phương thức trong combobox
                foreach ($functions as $function) {
                    preg_match('/\w+\s+(\w+)\(/', $function, $matches);
                    $method_name = isset($matches[1]) ? $matches[1] : $function;
                    echo "<option value='$method_name'>$method_name</option>";
                }
                ?>
            </select>

            <label for="xml_input">Tham số XML (Định dạng XML):</label>
            <textarea name="xml_input" id="xml_input" placeholder="Nhập dữ liệu định dạng XML"></textarea>

            <label for="username">Tham số Username:</label>
            <input type="text" name="username" id="username" placeholder="Nhập username">

            <label for="password">Tham số Password:</label>
            <input type="text" name="password" id="password" placeholder="Nhập password">

            <label for="convert">Tham số Convert:</label>
            <input type="text" name="convert" id="convert" placeholder="Nhập Convert">

            <button type="submit">Gọi phương thức</button>
        </form>

        <?php
        // Xử lý khi người dùng gửi form
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['soap_method'])) {
            $selected_method = $_POST['soap_method'];
            $xml_input = $_POST['xml_input'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $convert = $_POST['convert'] ?? '';

            // Kiểm tra định dạng XML
            if (!empty($xml_input)) {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($xml_input);
                if ($xml === false) {
                    echo "<p class='error'>Lỗi: Dữ liệu XML không hợp lệ!</p>";
                    foreach (libxml_get_errors() as $error) {
                        echo "<p class='error'>" . $error->message . "</p>";
                    }
                    exit;
                }
            }

            try {
                // Chuẩn bị tham số cho phương thức SOAP
                $params = [
                    'xmlInvData' => $xml_input, // Tham số XML
                    'username' => $username, // Tham số username
                    'password' => $password, // Tham số password
                    'convert' => $convert
                ];

                // Gọi phương thức được chọn
                $response = $client->$selected_method($params);

                // Hiển thị kết quả
                echo "<h3>Kết quả từ phương thức $selected_method:</h3>";
                echo "<pre>";
                print_r($response);
                echo "</pre>";
            } catch (SoapFault $fault) {
                echo "<h3>Lỗi khi gọi phương thức $selected_method:</h3>";
                echo "Fault code: " . $fault->faultcode . "<br>";
                echo "Fault string: " . $fault->faultstring . "<br>";
                echo "<h4>Request:</h4>";
                echo "<pre>" . htmlspecialchars($client->__getLastRequest()) . "</pre>";
                echo "<h4>Response:</h4>";
                echo "<pre>" . htmlspecialchars($client->__getLastResponse()) . "</pre>";
            } catch (Exception $e) {
                echo "<h3>Lỗi khác:</h3>";
                echo $e->getMessage();
            }
        }
        ?>
    </div>
</body>
</html>