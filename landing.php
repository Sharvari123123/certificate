<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CertifyChain - On-Chain Workshop Certificates on Shardeum</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        
        /* Dashboard Section */
        .dashboard {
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
        
        .dashboard-tabs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 40px;
        }
        
        .tab-button {
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            background: var(--light);
            color: var(--dark);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .tab-button.active {
            background: var(--gradient);
            color: white;
        }
        
        .certificate-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .certificate-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }
        
        .certificate-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .certificate-image {
            height: 180px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        
        .certificate-content {
            padding: 20px;
        }
        
        .certificate-content h3 {
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        
        .certificate-meta {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .certificate-actions {
            display: flex;
            gap: 10px;
        }
        
        .action-button {
            flex: 1;
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        
        .view-button {
            background: var(--light);
            color: var(--primary);
        }
        
        .share-button {
            background: var(--primary);
            color: white;
        }
        
        /* Create Certificate Section */
        .create-certificate {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: var(--shadow);
        }
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        /* Verification Section */
        .verification {
            padding: 80px 0;
            background: white;
        }
        
        .verification-container {
            display: flex;
            gap: 50px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .verification-form {
            flex: 1;
            min-width: 300px;
        }
        
        .verification-result {
            flex: 1;
            min-width: 300px;
            background: var(--light);
            padding: 30px;
            border-radius: 15px;
        }
        
        .qr-scanner {
            width: 100%;
            height: 250px;
            background: #f0f0f0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: #666;
        }
        
        /* Features Section */
        .features {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            background: var(--gradient);
            color: white;
        }
        
        /* Integration Section */
        .integration {
            padding: 80px 0;
            background: white;
        }
        
        .integration-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .integration-card {
            background: var(--light);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .integration-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }
        
        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            background: var(--gradient);
            color: white;
            text-align: center;
        }
        
        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .white-button {
            background: white;
            color: var(--primary);
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .white-button:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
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
            
            .button-group, .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .dashboard-tabs {
                flex-wrap: wrap;
            }
            
            .verification-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <i class="fas fa-certificate logo-icon"></i>
                    <span>CertifyChain</span>
                </div>
                <div class="nav-links">
                    <a href="landing.php">Home</a>
                    <a href="cert2.php">Create</a>
                    <a href="#features">Features</a>
                    <a href="#integrations">Integrations</a>
                </div>
                <div class="wallet-connect">
                    <div class="wallet-address">
                        <i class="fas fa-wallet"></i>
                        <span>Not Connected</span>
                    </div>
                    <button class="cta-button" id="connectWallet">
                        <i class="fas fa-plug"></i>
                        Connect Wallet
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="shardeum-badge">
                <i class="fas fa-bolt"></i>
                <span>Powered by Shardeum Unstablenet</span>
            </div>
            <h1>Issue Verifiable <span>Workshop Certificates</span> on Blockchain</h1>
            <p>Create immutable, tamper-proof digital certificates for your workshops with near-zero gas fees on Shardeum's scalable network.</p>
           <!-- <div class="button-group">
                <button class="cta-button">
                    <i class="fas fa-rocket"></i>
                   <a href="cert2.php" Get Started </a>
                </button>-->
                <div class="button-group">
                <a href="cert2.php" class="cta-button">
                <i class="fas fa-rocket"></i> Get Started
               </a>
               </div>
          <!--      <button class="secondary-button">
                    <i class="fas fa-search"></i>
                    Verify Certificate
                </button>-->
            </div>
        </div>
    </section>

    <!-- Dashboard Section -->
    <section class="dashboard" id="dashboard">
        <div class="container">
            <div class="section-title">
                <h2>Your Certificate Dashboard</h2>
                <p>Manage all your workshop certificates in one place</p>
            </div>
            
            <div class="dashboard-tabs">
                <button class="tab-button active">Issued by You</button>
                <button class="tab-button">Your Certificates</button>
                <button class="tab-button">Draft Templates</button>
            </div>
            
            <div class="certificate-grid">
                <div class="certificate-card">
                    <div class="certificate-image">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="certificate-content">
                        <h3>Web3 Development Workshop</h3>
                        <div class="certificate-meta">
                            <span>25 Participants</span>
                            <span>Oct 15, 2023</span>
                        </div>
                        <div class="certificate-actions">
                            <button class="action-button view-button">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="action-button share-button">
                                <i class="fas fa-share"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="certificate-card">
                    <div class="certificate-image">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <div class="certificate-content">
                        <h3>UI/UX Design Masterclass</h3>
                        <div class="certificate-meta">
                            <span>18 Participants</span>
                            <span>Sep 28, 2023</span>
                        </div>
                        <div class="certificate-actions">
                            <button class="action-button view-button">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="action-button share-button">
                                <i class="fas fa-share"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="certificate-card">
                    <div class="certificate-image">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="certificate-content">
                        <h3>Data Analytics Training</h3>
                        <div class="certificate-meta">
                            <span>32 Participants</span>
                            <span>Nov 5, 2023</span>
                        </div>
                        <div class="certificate-actions">
                            <button class="action-button view-button">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="action-button share-button">
                                <i class="fas fa-share"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Create Certificate Section -->
   <!-- <section class="create-certificate" id="create">
        <div class="container">
            <div class="section-title">
                <h2>Create New Certificate</h2>
                <p>Design and issue verifiable certificates on Shardeum blockchain</p>
            </div>
            
            <div class="form-container">
                <div class="form-step active">
                    <h3>Certificate Details</h3>
                    <div class="form-group">
                        <label for="workshopName">Workshop Name</label>
                        <input type="text" id="workshopName" placeholder="e.g., Web3 Development Fundamentals">
                    </div>
                    <div class="form-group">
                        <label for="workshopDescription">Description</label>
                        <textarea id="workshopDescription" placeholder="Describe the workshop content and learning objectives"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="workshopDate">Date</label>
                        <input type="date" id="workshopDate">
                    </div>
                    <div class="form-actions">
                        <button class="secondary-button">Cancel</button>
                        <button class="cta-button">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </section>-->

    <!-- Verification Section -->
    <section class="verification" id="verify">
        <div class="container">
            <div class="section-title">
                <h2>Verify Certificate</h2>
                <p>Check the authenticity of any workshop certificate</p>
            </div>
            
            <div class="verification-container">
                <div class="verification-form">
                    <div class="qr-scanner">
                        <i class="fas fa-qrcode"></i>
                        <span>Scan QR code to verify</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="certificateId">Certificate ID</label>
                        <input type="text" id="certificateId" placeholder="Enter certificate ID or transaction hash">
                    </div>
                    
                    <button class="cta-button" style="width: 100%;">
                        <i class="fas fa-search"></i> Verify Certificate
                    </button>
                </div>
                
                <div class="verification-result">
                    <h3>Verification Result</h3>
                    <p>Enter a certificate ID or scan a QR code to verify its authenticity on the Shardeum blockchain.</p>
                    <div class="verification-placeholder">
                        <i class="fas fa-shield-alt" style="font-size: 3rem; color: #ddd; margin: 20px 0;"></i>
                        <p>Results will appear here after verification</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose CertifyChain?</h2>
                <p>Leverage Shardeum's blockchain for verifiable credentials</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Low Gas Fees</h3>
                    <p>Shardeum's architecture ensures near-zero transaction costs, making it affordable to issue certificates.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-infinity"></i>
                    </div>
                    <h3>High Scalability</h3>
                    <p>Issue thousands of certificates without network congestion thanks to Shardeum's linear scaling.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Immutable Records</h3>
                    <p>Once issued, certificates cannot be altered or tampered with, ensuring permanent validity.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Instant Verification</h3>
                    <p>Verify the authenticity of any certificate in seconds using our tool or blockchain explorer.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Integration Section -->
    <section class="integration" id="integrations">
        <div class="container">
            <div class="section-title">
                <h2>Platform Integrations</h2>
                <p>Connect CertifyChain with your favorite platforms</p>
            </div>
            
            <div class="integration-cards">
                <div class="integration-card">
                    <i class="fab fa-linkedin" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                    <h3>LinkedIn</h3>
                    <p>Add certificates directly to LinkedIn profiles</p>
                </div>
                
                <div class="integration-card">
                    <i class="fab fa-discord" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                    <h3>Discord</h3>
                    <p>Role-gating and verification bot</p>
                </div>
                
                <div class="integration-card">
                    <i class="fas fa-envelope" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                    <h3>Email</h3>
                    <p>Send certificates directly to participants</p>
                </div>
                
                <div class="integration-card">
                    <i class="fas fa-api" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                    <h3>API Access</h3>
                    <p>Integrate with your existing systems</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Issue Blockchain Certificates?</h2>
            <p>Join the future of verifiable credentials on Shardeum's scalable network</p>
            <div class="cta-buttons">
                <button class="white-button">
                    <i class="fas fa-book"></i>
                    Read Documentation
                </button>
                <button class="white-button">
                    <i class="fas fa-play-circle"></i>
                    Watch Demo
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>CertifyChain</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Team</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">News</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Product</h4>
                    <ul>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Use Cases</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">API</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Tutorials</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Support</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>© 2023 CertifyChain. Built for Shardeum Builder Mini Hackathon. This is a demo application.</p>
            </div>
        </div>
    </footer>

    <script>
        // Wallet connection simulation
        document.getElementById('connectWallet').addEventListener('click', function() {
            const walletAddress = document.querySelector('.wallet-address span');
            walletAddress.textContent = '0x' + Math.random().toString(16).slice(2, 10) + '...' + Math.random().toString(16).slice(2, 6);
            
            const button = document.getElementById('connectWallet');
            button.innerHTML = '<i class="fas fa-check"></i> Connected';
            button.style.background = 'var(--success)';
        });
        
        // Tab switching simulation
        const tabButtons = document.querySelectorAll('.tab-button');
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                tabButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        // Simple form validation
        const formInputs = document.querySelectorAll('input, textarea');
        formInputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.style.borderColor = 'red';
                } else {
                    this.style.borderColor = '#ddd';
                }
            });
        });

 

    </script>
</body>
</html>