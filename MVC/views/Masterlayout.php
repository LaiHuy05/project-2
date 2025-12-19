<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../..//../BT1/tuan3_bai1.css">
    
</head>
<body>
    <div class="dd1">
        <div class="dd2">
            <h1><span style="color: white;">Slick</span>Red</h1>
            <div class="menu1">
                <ul>
                    <li><a href="">Home</a></li>
                    <li><a href="">About</a></li>
                    <li><a href="">Products</a></li>
                    <li><a href="">Design</a></li>
                    <li><a href="">Contact</a></li>
                </ul>
            </div>
            <table width="100%" cellspacing="0" style="margin:0px; padding-top:0px">
                <tr>
                    <td style="padding-top: 0px;vertical-align: top;width:25%; background:rgb(130 41 53)">
                            <div class="menu_left1">
                                <ul>
                                    <li><a href="./Capnhattacgia.php">Cập nhật tác giả</a></li>
                                    <li><a href="./Danhsachtacgia.php">Danh sách tác giả</a></li>
                                    <li><a href="">PHP</a></li>
                                    <li><a href="">Ajax</a></li>
                                    <li><a href="">JQuery</a></li>
                                    <li><a href="">Web design</a></li>
                                    <li><a href="">Web programming</a></li>
                                </ul>
                            </div>
                    </td>
                    <td style="padding-top: 0px;vertical-align: top;">
                    <?php 
        // Đây là đoạn còn thiếu nè
        if(isset($data["page"])){
            require_once "./MVC/Views/Pages/".$data["page"].".php";
        }
    ?>
                    </td>
                </tr>
            </table>
    
            <div class="footer1">
                <p>Điện thoại: 08907864. Địa chỉ: ẻyrbtfhdh </p>
                
            </div>
              
            
            
        </div>
    </div>
</body>
</html>