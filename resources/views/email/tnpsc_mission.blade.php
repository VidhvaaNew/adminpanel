<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Request for Appointment – TNPSC Mission 2025 Orientation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            background: linear-gradient(45deg, #007bff, #00c6ff);
            color: #ffffff;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 20px;
            font-size: 16px;
            color: #333333;
            line-height: 1.6;
        }
          .cta-button {
            display: block;
            width: 80%;
            margin: 20px auto;
            text-align: center;
            background: #ff5722;
            color: #ffffff;
            padding: 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            animation: fadeInOut 2s infinite alternate;
        }
        @keyframes fadeInOut {
            0% { opacity: 1; box-shadow: 0 0 10px rgba(255, 87, 34, 0.8); }
            100% { opacity: 0.6; box-shadow: 0 0 20px rgba(255, 87, 34, 1); }
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #ffffff;
            background: #007bff;
            padding: 15px;
            border-radius: 0 0 8px 8px;
        }
        /*.block{
            background-color: #f76b4d;
            padding: 40px; 
            text-align: center; 
            color: white
        }*/
        .block1{
            background-color: #df95f6;
            padding: 40px; 
/*            text-align: center; */
            color: black
        }

                @keyframes fadeInOut {
            0% { opacity: 0; }
            50% { opacity: 1; }
            100% { opacity: 0; }
        }

        .prize-container {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 80%;
            margin: auto;
        }

        .prize {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
            animation: fadeInOut 3s infinite;
        }

        .prize:nth-child(1) { animation-delay: 0s; color: #f1b513; } /*gold*/
        .prize:nth-child(2) { animation-delay: 1s; color: #9b9891; } /*silver*/
        .prize:nth-child(3) { animation-delay: 2s; color: #cd7f32; } /* Bronze */
        .prize:nth-child(4) { animation-delay: 3s; color: #28a745; }
        .prize:nth-child(5) { animation-delay: 4s; color: #dc3545; }


        @media screen and (max-width: 600px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"> Request for Appointment – TNPSC Mission 2025 </div>
        <div class="content">
            <p>Dear {{ $principalName }},</p>
            <p>Greetings from <b>Vidhvaa</b>!</p>
            <p class="block">We are thrilled to introduce <b>“TNPSC Mission 2025”</b>, a comprehensive test series crafted to help students ace the TNPSC Group II/IIA & Group IV exams. This program enhances knowledge, builds confidence, and drives success.</p>
            <p><b>Key Highlights:</b></p>
            <ul class="block1">
                <li>✅ <b>Daily State wide Live Online Exams</b> – 8:00 PM on the Vidhvaa Careermate App</li>
                <li>✅ <b>6870 Questions & 180 Tests</b> – Covering General Tamil/English, General Studies, Current Affairs, Apptitude & Mental ability and Mock Tests</li>
                <li>✅ <b>Weekly Rewards:</b> Top 10 aspirants win ₹1000/- each</li>
            </ul>
            <p style="text-align: center; font-size: 20px;"><b>🏆 Grand Finale on July 20, 2025 🏆</b></p>
            <ul class="prize-container">
                <li class="prize"><b>🥇 1st Prize:</b> ₹5,00,000/-</li>
                <li class="prize"><b>🥈 2nd Prize:</b> ₹2,00,000/-</li>
                <li class="prize"><b>🥉 3rd Prize:</b> ₹1,00,000/-</li>
                <li class="prize">🎉 100 Successive Winners: ₹5000/- each</li>
                <li class="prize">🎯 <b>Total Cash Prize Pool:</b> ₹15,00,000/-</li>
            </ul>
            <p>We would love to collaborate with your esteemed institution and conduct an orientation session at your convenience.</p>
            <p><b>For registrations & details:</b></p>
            <p>📞 +91 99408 72879 <a href="https://vidhvaa.com/TNPSC_Mission_25/FullPackage" class="cta-button">Click here for Full Package Details</a></p>
            <p>Looking forward to your positive response!</p>
            <p><b>Best Regards,</b><br>
            <b>M. Noor Mohamed</b><br>
            Head – Marketing<br>
            Vidhvaa<br>
            📞 +91 80156 80384</p>
        </div>
        <div class="footer">&copy; 2025 Vidhvaa. All rights reserved.</div>
    </div>
</body>
</html>
