<section id="home" class="hero text-center">
  <img src="/images/bg.jpg" alt="Hero Background" class="hero-bg">
  <div class="overlay"></div>
  <div class="hero-content">
    <h1>Solusi Digital untuk <span>Masa Depan</span></h1>
    <p>Kami membantu bisnis Anda membuat website profesional, modern, responsif, dan SEO-friendly untuk meningkatkan daya saing bisnis Anda di era digital.</p>
    <div class="hero-buttons">
      <a href="#contact" class="hero-btn primary">Mulai Sekarang</a>
      <a href="#portofolio" class="hero-btn secondary">Lihat Portofolio</a>
    </div>
  </div>
</section>

<style>
.hero {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  min-height: 100vh;
  box-sizing: border-box;
}

.hero-bg {
  position: absolute;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: 0;
}

.overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.2);
  z-index: 1;
}

.hero-content {
  position: relative;
  z-index: 2;
  max-width: 800px;
  padding: 20px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 25px;
}

.hero h1 {
  line-height: 1.2;
  font-weight: 700;
}

.hero h1 span {
  color: #f49d47;
}

.hero p {
  font-size: 1.2rem;
  line-height: 1.6;
  font-weight: 400;
  max-width: 600px;
  margin: 0 auto;
}

.hero-buttons {
  display: flex;
  justify-content: center;
  gap: 15px;
  flex-wrap: wrap;
  width: 100%;
}

.hero-btn {
  display: inline-block;
  font-weight: 600;
  padding: 12px 25px;
  border-radius: 25px;
  text-decoration: none;
  transition: background 0.3s, transform 0.2s;
}

.hero-btn.primary {
  background-color: #f49d47;
  color: #fff;
}

.hero-btn.primary:hover {
  background-color: #e07b2f;
  transform: translateY(-2px);
}

.hero-btn.secondary {
  background-color: #fff;
  color: #f49d47;
}

.hero-btn.secondary:hover {
  background-color: #f49d47;
  color: #fff;
}

@media (max-width: 768px) {
  .hero h1 {
    font-size: 2.8rem;
  }
  .hero p {
    font-size: 1em;
  }

  .hero-content {
    width: 100%;
    max-width: 100%;
    padding: 20px 15px;
    box-sizing: border-box;
    text-align: left;
    align-items: stretch;
    gap: 28px;
  }

  .hero-buttons {
    flex-direction: column;
    align-items: stretch;
    gap: 12px;
  }

  .hero-btn {
    display: block;
    width: 100%;
    text-align: center;
    border-radius: 8px;
    box-sizing: border-box; 
  }
}
</style>
