<footer class="footer">
  <div class="footer-container">

    <div class="footer-left">
      <img src="/images/logo.png" alt="Logo" class="footer-logo">
      <p class="footer-desc">
        JMC IT memberikan solusi digital terpercaya <br>
        untuk membantu bisnis Anda tumbuh lebih cepat.
      </p>
    </div>

    <div class="footer-right">

      <nav class="footer-nav">
        <a href="#home">Home</a>
        <a href="#services">Layanan</a>
        <a href="#portofolio">Portofolio</a>
        <a href="#contact">Kontak</a>
      </nav>

      <div class="footer-info">

        <div class="social">
          <a href="#"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" alt="Facebook"></a>
          <a href="#"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" alt="Instagram"></a>
          <a href="#"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/linkedin.svg" alt="LinkedIn"></a>
          <a href="#"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/twitter.svg" alt="Twitter"></a>
        </div>

        <div class="contact">
          <p class="address">Jl. Contoh No. 123, Jakarta, Indonesia</p>
          <p>
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/maildotru.svg" alt="Email">
            info@example.com
          </p>
          <p>
            <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/whatsapp.svg" alt="Telepon">
            +62 812 3456 7890
          </p>
        </div>

      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; {{ date('Y') }} JMC IT Consultant. All rights reserved.</p>
  </div>
</footer>

<style>
.footer {
  background: #0f172a;
  color: #e5e7eb;
  padding: 50px 20px 20px;
  font-family: "Inter", sans-serif;
}

.footer-container {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: 1fr 2fr; 
  gap: 50px;
  align-items: start;
}

.footer-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}
.footer-logo {
  width: 60px;       
  height: 60px;
  margin-bottom: 15px;
  border: 2px solid #ffffff; 
  border-radius: 50%;        
  object-fit: cover;          
  padding: 5px;             
}
.footer-desc {
  font-size: 14px;
  line-height: 1.6;
  color: #9ca3af;
}

.footer-right {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.footer-nav {
  display: flex;
  gap: 25px;
  flex-wrap: wrap;
  justify-content: flex-start;
}
.footer-nav a {
  color: #e5e7eb;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.2s;
}
.footer-nav a:hover {
  color: #f97316;
}

.footer-info {
  display: flex;
  justify-content: space-between;
  gap: 40px;
  flex-wrap: wrap;
}

.social {
  display: flex;
  gap: 15px;
}
.social img {
  width: 22px;
  height: 22px;
  filter: invert(90%) sepia(0%) saturate(0%) hue-rotate(180deg);
  transition: filter 0.2s;
}
.social a:hover img {
  filter: invert(58%) sepia(93%) saturate(452%) hue-rotate(350deg);
}

.contact p {
  margin: 4px 0;
  font-size: 14px;
  color: #d1d5db;
  display: flex;
  align-items: center;
  gap: 8px;
}
.contact img {
  width: 18px;
  height: 18px;
  filter: invert(90%) sepia(0%) saturate(0%) hue-rotate(180deg);
}
.address {
  margin-bottom: 8px;
}

.footer-bottom {
  margin-top: 40px;
  border-top: 1px solid #1e293b;
  padding-top: 15px;
  text-align: center;
  font-size: 13px;
  color: #9ca3af;
}

@media (max-width: 768px) {
  .footer-container {
    grid-template-columns: 1fr;
    text-align: center;
    gap: 30px;
  }
  .footer-left, .footer-right {
    align-items: center;
  }
  .footer-info {
    flex-direction: column;
    align-items: center;
  }
  .footer-nav {
    justify-content: center;
  }
}
</style>
