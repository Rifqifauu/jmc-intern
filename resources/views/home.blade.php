<!DOCTYPE html>
<html lang="id">
<head>
    <title>JMC IT Consultant</title>
    <link rel="icon" href="/logo.ico" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
::-webkit-scrollbar {
  width: 12px;             
  height: 12px;            
}
::-webkit-scrollbar-track {
  background: #f1f1f1;      
}
::-webkit-scrollbar-thumb {
  background-color: #f49d47; 
  border-radius: 10px;      
  border: 3px solid #f1f1f1; 
}
::-webkit-scrollbar-thumb:hover {
  background-color: #d97f2d; 
}

body, html {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    scroll-behavior: smooth;
}
.underline {
    width: 10em;              
    height: 10px;             
    border-radius: 9999px;
    margin: 10px auto 20px;
}
.basic-color {
    color: #f49d47;
}
.basic-background{
    background-color: #f49d47; 
}
.text-center {
    text-align: center;
}

h1, h2, h3 {
    margin: 0 0 20px 0;
    line-height: 1.2;
    font-weight: 700;
}

h1 { font-size: 4.5rem; }  
h2 { font-size: 2.8rem; }
h3 { font-size: 1.75rem; }

header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 70px; 
    background: #fff;
    z-index: 999;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
#hero {
    padding: 0; 
}


section {
    min-height: 100vh;
    width: 100%;
    box-sizing: border-box;
    padding: 50px  0px; 
    position: relative;
    scroll-margin-top: 70px; 
       border-bottom: 3px solid #f49d47; 
}

@media (max-width: 768px) {
  h1 { font-size: 2rem; }   
  h2 { font-size: 1.75rem; } 
  h3 { font-size: 1.25rem;} 
  section {
    padding: 30px 20px;
    scroll-margin-top: 60px;
  }
}

[data-animate]{
  opacity:0;
  transform: translateY(16px);
  transition: opacity .6s ease, transform .6s ease, filter .6s ease;
  will-change: opacity, transform, filter;
  filter: blur(2px);
}
[data-animate].in{
  opacity:1;
  transform:none;
  filter: blur(0);
}

[data-animate="fade-up"]     { transform: translateY(24px); }
[data-animate="fade-down"]   { transform: translateY(-24px); }
[data-animate="fade-left"]   { transform: translateX(-24px); }
[data-animate="fade-right"]  { transform: translateX(24px); }
[data-animate="zoom-in"]     { transform: scale(.95); }
[data-animate="zoom-out"]    { transform: scale(1.05); }

[data-duration="300"]{ transition-duration:.3s; }
[data-duration="600"]{ transition-duration:.6s; }
[data-duration="900"]{ transition-duration:.9s; }

section h1, section h2, section h3 {
    margin-top: 0;
}
section > * {
    margin-top: 0;
    padding-top: 0;
}

</style>
</head>
<body>
    @include('components.header') 

    <div id="body">
        <section id="hero">
            <div data-animate="fade-up">
                @include('components.hero')
            </div>
        </section>

        <section id="services">
            <div data-animate="fade-right" data-delay="100">
                @include('components.services')
            </div>
        </section>

        <section id="portofolio">
            <div data-animate="fade-left" data-delay="200">
                @include('components.portofolio')
            </div>
        </section>

        <section id="contact">
            <div data-animate="zoom-in" data-delay="300">
                @include('components.contact')
            </div>
        </section>
    </div>

    @include('components.footer')

<script>
(function(){
  const els = document.querySelectorAll('[data-animate]');
  if(!('IntersectionObserver' in window) || els.length === 0){
    els.forEach(el => el.classList.add('in'));
    return;
  }
  const io = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        const el = entry.target;
        const delay = parseInt(el.getAttribute('data-delay') || '0', 10);
        setTimeout(() => el.classList.add('in'), delay);
        obs.unobserve(el);
      }
    });
  }, { threshold: 0.15, rootMargin: "0px 0px -10% 0px" });

  els.forEach(el => io.observe(el));
})();
</script>
</body>
</html>
