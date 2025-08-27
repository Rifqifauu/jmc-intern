<div class="navbar">
  <div class="container">
    <div class="logo">
      <img src="/images/logo-jmc.jpg" alt="JMC Logo" 
           style="filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.7));" />
    </div>

    <nav class="links" id="nav-links">
      <a href="#home" class="active">Home</a>
      <a href="#services">Layanan</a>
      <a href="#portofolio">Portofolio</a>
      <a href="#contact">Kontak</a>
      <a id="konsultasi" href="#contact">Konsultasi Gratis</a>
    </nav>

    <div class="menu-toggle" id="menu-toggle">&#9776;</div>

    <a href="#contact" class="nav-btn desktop-only">Konsultasi Gratis</a>
  </div>
</div>

<style>
    #konsultasi {
        display: none ;
    }
.navbar {
  position: fixed;
  top: 0;
  width: 100%;
  background: #fff;
  border-bottom: 1px solid #ddd;
  z-index: 100;
}

.container {
  max-width: 1200px;
  margin: auto;
  padding: 10px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo img {
  height: 50px;
  width: auto;
}

.links {
  display: flex;
  gap: 40px;
}

.links a {
  text-decoration: none;
  color: #333;
  padding-bottom: 10px;
  transition: color 0.3s, border-bottom 0.3s;
}

.links a:hover {
  color: #f49d47;
}

.links a.active {
  border-bottom: 2px solid #f49d47;
  color: #f49d47;
  font-weight: bold;
}

.nav-btn {
  padding: 10px 22px;
  border-radius: 100px;
  text-decoration: none;
  color: #fff;
  background: #f49d47;
  transition: background 0.3s;
}

.nav-btn:hover {
  background: #d97f2d;
}

.menu-toggle {
  display: none;
  font-size: 28px;
  cursor: pointer;
}

.desktop-only { display: inline-block; }

@media (max-width: 768px) {
  .menu-toggle { display: block; }
#konsultasi{
    display: block;
}
  .links {
    display: none;
    position: absolute;
    top: 60px;
    left: 0;
    width: 100%;
    flex-direction: column;
    background: #fff;
    padding: 8px 0;
    border-top: 1px solid #ddd;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    gap: 6px;
  }

  .links.show {
    display: flex;
    animation: slideDown 0.3s ease;
  }

  .links a {
    display: block;
    padding: 10px 0;
    text-align: center;
    border-radius: 0;
    background: none;
    color: #333;
  }

  .links a.active {
    border-bottom: none;
    color: #f49d47;
  }

  .desktop-only { display: none; }
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.getElementById('menu-toggle');
  const navLinks = document.getElementById('nav-links');
  const links = document.querySelectorAll('.links a');

  menuToggle.addEventListener('click', () => {
    navLinks.classList.toggle('show');
  });

  links.forEach(link => {
    link.addEventListener('click', () => {
      links.forEach(l => l.classList.remove('active'));
      link.classList.add('active');
      if (navLinks.classList.contains('show')) {
        navLinks.classList.remove('show');
      }
    });
  });
});
</script>
