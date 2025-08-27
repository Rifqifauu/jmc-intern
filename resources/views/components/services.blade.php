@php
    $jsonPath = public_path('data/services.json');
    $services = json_decode(file_get_contents($jsonPath), true);
@endphp

<div id="services" class="services-container">
    <div style="text-align: center;">
    <h2>Layanan <span class="basic-color">Kami</span></h2>
    <div class="underline basic-background"></div>
    <p>Temukan layanan yang sedang Anda butuhkan, kami siap membantu dengan sepenuh hati.</p>
    </div>
    @foreach($services as $service)
        <div class="service-card">
            <div class="service-image">
                <img src="{{ $service['image'] }}" alt="{{ $service['title'] }}">
            </div>
            <div class="service-content">
                <h3>{{ $service['title'] }}</h3>
                <p class="desc">{{ $service['desc'] }}</p>

                <div class="features">
                    @foreach($service['features'] as $feature)
                        <div class="feature-item">
                            <span class="icon">✔</span> {{ $feature }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ $service['link'] }}" class="btn basic-color">Selengkapnya</a>
            </div>
        </div>
    @endforeach
</div>

<style>

    #services {
      display: flex;
      flex-direction: column;
      gap: 50px;
      align-items: center;
      background: #fff0e8;
    }

    .service-card {
      display: flex;
      align-items: stretch; 
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      max-width: 1000px;
      width: 100%;
      height: 22em;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden; 
    }

    .service-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .service-image {
      flex: 0 0 360px; 
      height: 100%; 
    }

    .service-image img {
      width: 100%;
      height: 100%; 
      object-fit: cover;
      border-radius: 0 80px 80px 0; 
    }

    .service-content {
      flex: 1;
      padding: 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .service-content h3 {
      font-size: 1.6rem;
      margin-bottom: 12px;
      color: #333;
    }

    .service-content .desc {
      color: #666;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px 20px;
      margin-bottom: 20px;
    }

    .feature-item {
      font-size: 0.95rem;
      color: #444;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .feature-item .icon {
      font-weight: bold;
    }

    .btn {
      padding: 10px 22px;
      border-radius: 100px;
      text-decoration: none;
      font-size: 0.95rem;
      transition: background 0.3s ease;
      align-self: flex-start;
       border: 2px solid #f49d47;
    }
    .btn:hover{
    background-color: #f49d47;
    color: #fff;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .service-card {
        flex-direction: column;
        height: auto;
        text-align: left;
      }
      .service-image {
        flex: none;
        width: 100%;
        height: 220px;
      }
      .service-image img {
        border-radius: 0;
      }
      .service-content {
        padding: 20px;
      }
      .features {
        grid-template-columns: 1fr;
      }
    }
</style>
