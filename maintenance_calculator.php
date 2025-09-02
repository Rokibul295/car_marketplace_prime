<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Calculator - CarPrime</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .calculator-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .calc-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .calc-header h1 {
            color: #1e3c72;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .calc-header p {
            color: #666;
            font-size: 1.1rem;
        }
        .calculator-form {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-section {
            margin-bottom: 30px;
        }
        .form-section h3 {
            color: #1e3c72;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-section h3 i {
            color: #667eea;
        }
        .input-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        .form-group input,
        .form-group select {
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .calculate-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }
        .calculate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.3);
        }
        .results-section {
            margin-top: 30px;
            display: none;
        }
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .result-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }
        .result-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .result-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .detailed-breakdown {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-top: 20px;
        }
        .breakdown-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .breakdown-item:last-child {
            border-bottom: none;
            font-weight: 600;
            font-size: 1.1rem;
            color: #1e3c72;
        }
        .tips-section {
            background: #e8f4fd;
            padding: 20px;
            border-radius: 15px;
            margin-top: 30px;
            border-left: 4px solid #667eea;
        }
        .tips-section h4 {
            color: #1e3c72;
            margin-bottom: 15px;
        }
        .tips-list {
            list-style: none;
            padding: 0;
        }
        .tips-list li {
            padding: 8px 0;
            padding-left: 20px;
            position: relative;
        }
        .tips-list li::before {
            content: '💡';
            position: absolute;
            left: 0;
        }
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="calculator-container">
        <div class="calc-header">
            <h1><i class="fas fa-calculator"></i> Maintenance Cost Calculator</h1>
            <p>Get accurate estimates for your vehicle's annual maintenance costs</p>
        </div>

        <div class="calculator-form">
            <form id="maintenanceForm">
                <!-- Vehicle Information -->
                <div class="form-section">
                    <h3><i class="fas fa-car"></i> Vehicle Information</h3>
                    <div class="input-grid">
                        <div class="form-group">
                            <label for="vehicle_type">Vehicle Type</label>
                            <select id="vehicle_type" name="vehicle_type" required>
                                <option value="">Select Vehicle Type</option>
                                <option value="sedan">Sedan</option>
                                <option value="suv">SUV</option>
                                <option value="truck">Truck</option>
                                <option value="luxury">Luxury Vehicle</option>
                                <option value="sports">Sports Car</option>
                                <option value="electric">Electric Vehicle</option>
                                <option value="hybrid">Hybrid Vehicle</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="car_year">Manufacturing Year</label>
                            <input type="number" id="car_year" name="car_year" min="1990" max="2024" value="2020" required>
                        </div>
                        <div class="form-group">
                            <label for="mileage">Current Mileage</label>
                            <input type="number" id="mileage" name="mileage" min="0" step="1000" value="50000" required>
                        </div>
                        <div class="form-group">
                            <label for="condition">Vehicle Condition</label>
                            <select id="condition" name="condition" required>
                                <option value="excellent">Excellent</option>
                                <option value="good">Good</option>
                                <option value="fair">Fair</option>
                                <option value="poor">Poor</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Usage Information -->
                <div class="form-section">
                    <h3><i class="fas fa-road"></i> Usage Information</h3>
                    <div class="input-grid">
                        <div class="form-group">
                            <label for="annual_miles">Annual Mileage</label>
                            <input type="number" id="annual_miles" name="annual_miles" min="1000" step="1000" value="12000" required>
                        </div>
                        <div class="form-group">
                            <label for="driving_style">Driving Style</label>
                            <select id="driving_style" name="driving_style" required>
                                <option value="conservative">Conservative</option>
                                <option value="normal">Normal</option>
                                <option value="aggressive">Aggressive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="climate">Climate</label>
                            <select id="climate" name="climate" required>
                                <option value="mild">Mild</option>
                                <option value="hot">Hot</option>
                                <option value="cold">Cold</option>
                                <option value="extreme">Extreme</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="calculate-btn">
                    <i class="fas fa-calculator"></i> Calculate Maintenance Cost
                </button>
            </form>

            <!-- Results Section -->
            <div id="resultsSection" class="results-section">
                <h3><i class="fas fa-chart-pie"></i> Estimated Costs</h3>
                
                <div class="results-grid">
                    <div class="result-card">
                        <div class="result-value" id="annualCost">$0</div>
                        <div class="result-label">Annual Cost</div>
                    </div>
                    <div class="result-card">
                        <div class="result-value" id="monthlyCost">$0</div>
                        <div class="result-label">Monthly Cost</div>
                    </div>
                    <div class="result-card">
                        <div class="result-value" id="perMileCost">$0</div>
                        <div class="result-label">Cost per Mile</div>
                    </div>
                </div>

                <div class="detailed-breakdown">
                    <h4>Cost Breakdown</h4>
                    <div class="breakdown-item">
                        <span>Base Maintenance</span>
                        <span id="baseCost">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Mileage Factor</span>
                        <span id="mileageCost">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Age Factor</span>
                        <span id="ageCost">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Condition Factor</span>
                        <span id="conditionCost">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Usage Factor</span>
                        <span id="usageCost">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Climate Factor</span>
                        <span id="climateCost">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span><strong>Total Annual Cost</strong></span>
                        <span id="totalCost"><strong>$0</strong></span>
                    </div>
                </div>

                <div class="tips-section">
                    <h4><i class="fas fa-lightbulb"></i> Maintenance Tips</h4>
                    <ul class="tips-list">
                        <li>Regular oil changes can extend engine life</li>
                        <li>Check tire pressure monthly for better fuel efficiency</li>
                        <li>Follow manufacturer's maintenance schedule</li>
                        <li>Address small issues before they become major problems</li>
                        <li>Keep detailed maintenance records for resale value</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="back-link">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
        </div>
    </div>

    <script>
        document.getElementById('maintenanceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const vehicleType = document.getElementById('vehicle_type').value;
            const carYear = parseInt(document.getElementById('car_year').value);
            const mileage = parseInt(document.getElementById('mileage').value);
            const condition = document.getElementById('condition').value;
            const annualMiles = parseInt(document.getElementById('annual_miles').value);
            const drivingStyle = document.getElementById('driving_style').value;
            const climate = document.getElementById('climate').value;
            
            // Calculate costs
            const currentYear = new Date().getFullYear();
            const age = currentYear - carYear;
            
            // Base costs by vehicle type
            const baseCosts = {
                'sedan': 350,
                'suv': 450,
                'truck': 500,
                'luxury': 800,
                'sports': 1000,
                'electric': 250,
                'hybrid': 300
            };
            
            // Condition multipliers
            const conditionMultipliers = {
                'excellent': 0.8,
                'good': 1.0,
                'fair': 1.4,
                'poor': 2.0
            };
            
            // Driving style multipliers
            const drivingMultipliers = {
                'conservative': 0.8,
                'normal': 1.0,
                'aggressive': 1.3
            };
            
            // Climate multipliers
            const climateMultipliers = {
                'mild': 1.0,
                'hot': 1.2,
                'cold': 1.3,
                'extreme': 1.5
            };
            
            // Calculate individual components
            let baseCost = baseCosts[vehicleType] || 400;
            let mileageCost = mileage * 0.002;
            let ageCost = age * 80;
            let conditionMultiplier = conditionMultipliers[condition] || 1.0;
            let drivingMultiplier = drivingMultipliers[drivingStyle] || 1.0;
            let climateMultiplier = climateMultipliers[climate] || 1.0;
            let usageCost = annualMiles * 0.01;
            
            // Calculate total
            let total = (baseCost + mileageCost + ageCost + usageCost) * conditionMultiplier * drivingMultiplier * climateMultiplier;
            
            // Display results
            document.getElementById('baseCost').textContent = '$' + Math.round(baseCost).toLocaleString();
            document.getElementById('mileageCost').textContent = '$' + Math.round(mileageCost).toLocaleString();
            document.getElementById('ageCost').textContent = '$' + Math.round(ageCost).toLocaleString();
            document.getElementById('conditionCost').textContent = '$' + Math.round((baseCost + mileageCost + ageCost) * (conditionMultiplier - 1)).toLocaleString();
            document.getElementById('usageCost').textContent = '$' + Math.round(usageCost).toLocaleString();
            document.getElementById('climateCost').textContent = '$' + Math.round(total * (climateMultiplier - 1)).toLocaleString();
            
            document.getElementById('totalCost').innerHTML = '<strong>$' + Math.round(total).toLocaleString() + '</strong>';
            document.getElementById('annualCost').textContent = '$' + Math.round(total).toLocaleString();
            document.getElementById('monthlyCost').textContent = '$' + Math.round(total / 12).toLocaleString();
            document.getElementById('perMileCost').textContent = '$' + (total / annualMiles).toFixed(2);
            
            // Show results
            document.getElementById('resultsSection').style.display = 'block';
            
            // Smooth scroll to results
            document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</body>
</html>