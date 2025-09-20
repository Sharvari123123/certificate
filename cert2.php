<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate your certificate</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2b50ec;
            --primary-dark: #1e3aba;
            --secondary: #6c0eb7;
            --accent: #ff2d75;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-accent: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-hover: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--dark);
            background-color: #fafafa;
            overflow-x: hidden;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .logo-icon {
            color: var(--secondary);
            font-size: 1.8rem;
        }
        
        .nav-links {
            display: flex;
            gap: 30px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-links a:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px;
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover:after {
            width: 100%;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .wallet-connect {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .wallet-address {
            background: var(--light);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .wallet-address i {
            color: var(--success);
        }
        
        .cta-button {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow);
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }
        
        /* Hero Section */
        .hero {
            padding: 160px 0 100px;
            background: linear-gradient(135deg, #f5f7ff 0%, #e8edff 100%);
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--dark);
            line-height: 1.2;
        }
        
        .hero h1 span {
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .hero p {
            font-size: 1.2rem;
            color: #666;
            margin: 0 auto 40px;
            max-width: 600px;
            line-height: 1.6;
        }
        
        .shardeum-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(43, 80, 236, 0.1);
            padding: 8px 16px;
            border-radius: 20px;
            margin-bottom: 20px;
            color: var(--primary);
            font-weight: 500;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .secondary-button {
            background-color: white;
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .secondary-button:hover {
            background-color: #f0f3ff;
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }
        
        /* Certificate Generator Section */
        .certificate-generator {
            padding: 80px 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--dark);
        }
        
        .section-title p {
            color: #666;
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.1rem;
        }
        
        .generator-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .form-section {
            flex: 1;
            min-width: 300px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow);
        }
        
        .preview-section {
            flex: 1;
            min-width: 300px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        
        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(43, 80, 236, 0.1);
        }
        
        .customization-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        #update-preview {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: var(--shadow);
        }
        
        #update-preview:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }
        
        .certificate-preview {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
        }
        
        #certificate-canvas {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }
        
        .download-btn {
            background: var(--success);
            color: white;
            border: none;
            padding: 16px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .download-btn:hover {
            background: #3bb4e0;
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        
        .footer-column h4 {
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .footer-column ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-column ul li a:hover {
            color: white;
        }
        
        .copyright {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #ccc;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .generator-container {
                flex-direction: column;
            }
            
            .customization-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
   <!-- <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <span class="logo-icon">📜</span>
                    <span>Certify</span>
                </div>
                <div class="nav-links">
                    <a href="#">Dashboard</a>
                    <a href="#">Templates</a>
                    <a href="#">Verification</a>
                    <a href="#">Pricing</a>
                </div>
                <!<div class="wallet-connect">
                    <div class="wallet-address">
                        <i>🔗</i>
                        <span>Connected</span>
                    </div>
                    <button class="cta-button">
                        <i>+</i>
                        Create New
                    </button>
                </div>
            </nav>
        </div>
    </header>-->

    <!-- Hero Section -->
   <!-- <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="shardeum-badge">
                    <span>🔗</span>
                    <span>Powered by Shardeum</span>
                </div>
                <h1>Create <span>Elegant Certificates</span> in Minutes</h1>
                <p>Design, customize, and issue professional certificates with our easy-to-use generator. Perfect for courses, events, and achievements.</p>
                <div class="button-group">
                    <button class="cta-button">
                        <i>🚀</i>
                        Get Started
                    </button>
                    <button class="secondary-button">
                        <i>📚</i>
                        View Examples
                    </button>
                </div>
            </div>
        </div>
    </section>-->

    <!-- Certificate Generator Section -->
    <section class="certificate-generator">
        <div class="container">
            <div class="section-title">
                <h2>Create your certificate !</h2>
                <p>Customize and generate your certificate with the form below</p>
            </div>
            
            <div class="generator-container">
                <div class="form-section">
                    <h3>Certificate Details</h3>
                    <form id="certificate-form">
                        <div class="form-group">
                            <label for="recipient-name">Recipient Name</label>
                            <input type="text" id="recipient-name" placeholder="Enter recipient's name">
                        </div>
                        
                        <div class="form-group">
                            <label for="course-name">Workshop Name</label>
                            <input type="text" id="course-name" placeholder="Enter workshop name" >
                        </div>
                        
                        <div class="form-group">
                            <label for="completion-date">Completion Date</label>
                            <input type="date" id="completion-date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="issuing-organization">Issuing Organization</label>
                            <input type="text" id="issuing-organization" placeholder="Enter organization name" >
                        </div>
                        
                        <div class="form-group">
                            <label for="certificate-title">Certificate Title</label>
                            <input type="text" id="certificate-title" placeholder="Enter certificate title" >
                        </div>
                        
                        <h3>Customization</h3>
                        <div class="customization-options">
                            <div class="form-group">
                                <label for="text-color">Text Color</label>
                                <input type="color" id="text-color" value="#2c3e50">
                            </div>
                            
                            <div class="form-group">
                                <label for="border-color">Accent Color</label>
                                <input type="color" id="border-color" value="#3498db">
                            </div>
                            
                            <div class="form-group">
                                <label for="background-color">Background Color</label>
                                <input type="color" id="background-color" value="#ffffff">
                            </div>
                            
                            <div class="form-group">
                                <label for="font-family">Font Family</label>
                                <select id="font-family">
                                    <option value="Georgia">Georgia (Elegant)</option>
                                    <option value="Playfair Display">Playfair Display (Formal)</option>
                                    <option value="Arial">Arial (Clean)</option>
                                    <option value="Times New Roman">Times New Roman (Classic)</option>
                                    <option value="Verdana">Verdana (Modern)</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="button" id="update-preview">Update Preview</button>
                    </form>
                </div>
                
                <div class="preview-section">
                    <h3>Certificate Preview</h3>
                    <div class="certificate-preview">
                        <canvas id="certificate-canvas" width="800" height="600"></canvas>
                    </div>
                    
                    <form action="download.php" method="post" target="_blank">
                        <input type="hidden" name="image_data" id="image-data">
                        <button type="submit" class="download-btn">
                            <i>📥</i>
                            Download Certificate
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>Product</h4>
                    <ul>
                        <li><a href="#">Templates</a></li>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">API</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Community</a></li>
                        <li><a href="#">Partners</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Security</a></li>
                        <li><a href="#">Compliance</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Certify. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('certificate-canvas');
            const ctx = canvas.getContext('2d');
            const form = document.getElementById('certificate-form');
            const updateButton = document.getElementById('update-preview');
            const imageDataInput = document.getElementById('image-data');
            
            // Draw the initial certificate
            drawCertificate();
            
            // Update certificate when the button is clicked
            updateButton.addEventListener('click', drawCertificate);
            
            function drawCertificate() {
                // Get form values
                const recipientName = document.getElementById('recipient-name').value;
                const courseName = document.getElementById('course-name').value;
                const completionDate = document.getElementById('completion-date').value;
                const issuingOrg = document.getElementById('issuing-organization').value;
                const certTitle = document.getElementById('certificate-title').value;
                const textColor = document.getElementById('text-color').value;
                const accentColor = document.getElementById('border-color').value;
                const bgColor = document.getElementById('background-color').value;
                const fontFamily = document.getElementById('font-family').value;
                
                // Format date
                const dateObj = new Date(completionDate);
                const formattedDate = dateObj.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                // Clear canvas
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // Draw background with subtle gradient
                const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
                gradient.addColorStop(0, bgColor);
                gradient.addColorStop(1, LightenDarkenColor(bgColor, 10));
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // Draw elegant header line
                ctx.strokeStyle = accentColor;
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(canvas.width / 2 - 150, 80);
                ctx.lineTo(canvas.width / 2 + 150, 80);
                ctx.stroke();
                
                // Draw title with elegant typography
                ctx.fillStyle = textColor;
                ctx.font = `bold 42px ${fontFamily}`;
                ctx.textAlign = 'center';
                ctx.fillText(certTitle, canvas.width / 2, 140);
                
                // Draw "awarded to" text
                ctx.font = `italic 24px ${fontFamily}`;
                ctx.fillText("This certificate is proudly presented to", canvas.width / 2, 200);
                
                // Draw recipient name with emphasis
                ctx.font = `bold 38px ${fontFamily}`;
                ctx.fillStyle = accentColor;
                ctx.fillText(recipientName, canvas.width / 2, 260);
                
                // Draw "for completion of" text
                ctx.font = `22px ${fontFamily}`;
                ctx.fillStyle = textColor;
                ctx.fillText("for successfully completing", canvas.width / 2, 310);
                
                // Draw course name
                ctx.font = `bold 28px ${fontFamily}`;
                ctx.fillText(courseName, canvas.width / 2, 360);
                
                // Draw date
                ctx.font = `20px ${fontFamily}`;
                ctx.fillText(`Completed on ${formattedDate}`, canvas.width / 2, 420);
                
                // Draw issuing organization
                ctx.font = `italic 22px ${fontFamily}`;
                ctx.fillText(issuingOrg, canvas.width / 2, 480);
                
                // Draw signature area
                ctx.strokeStyle = textColor;
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(canvas.width / 2 - 120, 530);
                ctx.lineTo(canvas.width / 2 + 120, 530);
                ctx.stroke();
                
                ctx.font = `18px ${fontFamily}`;
                ctx.fillText("Authorized Signature", canvas.width / 2, 560);
                
                // Draw decorative elements
                drawDecorativeElements();
                
                function drawDecorativeElements() {
                    // Draw subtle corner elements
                    ctx.strokeStyle = LightenDarkenColor(accentColor, 40);
                    ctx.lineWidth = 1;
                    
                    // Top-left decorative element
                    drawCornerElement(40, 40);
                    // Top-right decorative element
                    drawCornerElement(canvas.width - 40, 40, true);
                    // Bottom-left decorative element
                    drawCornerElement(40, canvas.height - 40, false, true);
                    // Bottom-right decorative element
                    drawCornerElement(canvas.width - 40, canvas.height - 40, true, true);
                    
                    function drawCornerElement(x, y, flipX = false, flipY = false) {
                        ctx.save();
                        ctx.translate(x, y);
                        if (flipX) ctx.scale(-1, 1);
                        if (flipY) ctx.scale(1, -1);
                        
                        ctx.beginPath();
                        ctx.moveTo(0, 0);
                        ctx.lineTo(20, 0);
                        ctx.lineTo(0, 20);
                        ctx.stroke();
                        
                        ctx.restore();
                    }
                }
                
                // Helper function to lighten or darken a color
                function LightenDarkenColor(col, amt) {
                    let usePound = false;
                    if (col[0] === "#") {
                        col = col.slice(1);
                        usePound = true;
                    }
                    
                    let num = parseInt(col, 16);
                    let r = (num >> 16) + amt;
                    if (r > 255) r = 255;
                    else if (r < 0) r = 0;
                    
                    let b = ((num >> 8) & 0x00FF) + amt;
                    if (b > 255) b = 255;
                    else if (b < 0) b = 0;
                    
                    let g = (num & 0x0000FF) + amt;
                    if (g > 255) g = 255;
                    else if (g < 0) g = 0;
                    
                    return (usePound ? "#" : "") + (g | (b << 8) | (r << 16)).toString(16);
                }
                
                // Store the image data for download
                imageDataInput.value = canvas.toDataURL('image/png');
            }
            
            // Initial draw
            drawCertificate();
        });
    </script>
</body>
</html>