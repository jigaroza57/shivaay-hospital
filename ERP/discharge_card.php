<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Discharge Card</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fc;
            padding: 20px;
        }

        .card {
            width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #cbd2e0;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2b4c7e;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #2b4c7e;
        }

        .section-title {
            background: #e4ecf7;
            padding: 8px;
            font-weight: bold;
            color: #2b4c7e;
            border-left: 4px solid #2b4c7e;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        td,
        th {
            border: 1px solid #bfc7d5;
            padding: 8px;
            border-radius: 4px;
            font-size: 14px;
        }

        .print-btn {
            background: #2b4c7e;
            color: white;
            padding: 10px 20px;
            border: none;
            float: right;
            margin-bottom: 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #1e3558;
        }

        @media print {
            .print-btn {
                display: none;
            }

            body {
                background: white;
            }

            .card {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>

<body>

    <button class="print-btn" onclick="window.print()">Print</button>

    <div class="card">

        <div class="header">
            <h2><b>Shivaay Children Hospital</b></h2>
            <p>Discharge Card</p>
        </div>

        <!-- Patient Details -->
        <div class="section-title">PATIENT DETAILS</div>
        <table>
            <tr>
                <th>Patient Name</th>
                <td>ABC XYZ</td>
                <th>SPH ID</th>
                <td>12548</td>
            </tr>
            <tr>
                <th>Date of Admission</th>
                <td>10-01-2025</td>
                <th>Date of Discharge</th>
                <td>12-01-2025</td>
            </tr>
            <tr>
                <th>Admitted For</th>
                <td colspan="3">LSCS</td>
            </tr>
        </table>

        <!-- Baby Details -->
        <div class="section-title">BABY DETAILS</div>
        <table>
            <tr>
                <th>Date of Delivery</th>
                <td>11-01-2025 (10:20 AM)</td>
                <th>Weight</th>
                <td>3.2 Kg</td>
            </tr>
            <tr>
                <th>Gender</th>
                <td>Female</td>
                <th>Handover</th>
                <td>Mother</td>
            </tr>
            <tr>
                <th>Mother Blood Group</th>
                <td>A-Negative</td>
                <th>Newborn Blood Group</th>
                <td>O-Positive</td>
            </tr>
            <tr>
                <th>Pediatrician</th>
                <td colspan="3">Dr. ABC</td>
            </tr>
        </table>

        <!-- Diagnosis -->
        <div class="section-title">FINAL DIAGNOSIS</div>
        <table>
            <tr>
                <td>Full Term Pregnancy With LSCS – Healthy Baby Delivered.</td>
            </tr>
        </table>

        <!-- History -->
        <div class="section-title">CLINICAL HISTORY & EXAMINATION</div>
        <table>
            <tr>
                <td>No major complaints. Regular antenatal checkup. All vitals stable.</td>
            </tr>
        </table>

        <!-- Course -->
        <div class="section-title">COURSE DURING HOSPITAL STAY</div>
        <table>
            <tr>
                <td>Post-operative recovery uneventful. Mother & Baby stable.</td>
            </tr>
        </table>

        <!-- Treatment -->
        <div class="section-title">TREATMENT GIVEN</div>
        <table>
            <tr><td>IV Fluids, Antibiotics, Pain Management, Routine Post-Delivery Care.</td></tr>
        </table>

        <!-- Discharge Treatment -->
        <div class="section-title">TREATMENT ON DISCHARGE</div>
        <table>
            <tr><td>Tab. XYZ – 5 days  
                <br>Tab. ABC – 3 days  
                <br>Continue Iron & Calcium Tablets</td></tr>
        </table>

        <!-- Advice -->
        <div class="section-title">ADVICE ON DISCHARGE</div>
        <table>
            <tr>
                <td>
                    • Normal diet  
                    <br>• Keep wound clean  
                    <br>• No heavy lifting  
                    <br>• Come immediately if fever/pain increases  
                </td>
            </tr>
        </table>

        <!-- Follow-up -->
        <div class="section-title">FOLLOW UP</div>
        <table>
            <tr>
                <td>Next follow-up on: <b>20-01-2025 (10:00 AM)</b></td>
            </tr>
        </table>

    </div>
</body>

</html>
