@php
    $json = file_get_contents(public_path('data/portfolio.json'));
    $data = json_decode($json, true);
    $projects = $data['projects'];
@endphp

<div class="portfolio">
        <div style="text-align: center;">
    <h2>Portofolio <span class="basic-color">Kami</span></h2>
    <div class="underline basic-background"></div>
    <p></p>
    </div>
    <div class="portfolio-grid">
        <div class="portfolio-detail">
            <div class="portfolio-image">
                <img id="portfolio-image" src="{{ $projects[0]['image'] }}" alt="">
            </div>
            <div class="portfolio-footer">
                <p id="portfolio-description">{{ $projects[0]['description'] }}</p>
            </div>
        </div>

        <div class="portfolio-sidebar">
            <ul class="portfolio-list">
                @foreach($projects as $index => $project)
                    <li onclick="showPortfolio({{ $index }})" id="item-{{ $index }}">
                        {{ $project['name'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<script>
    const projects = @json($projects);

    function showPortfolio(index) {
        document.getElementById('portfolio-image').src = projects[index].image;
        document.getElementById('portfolio-description').innerText = projects[index].description;
        document.querySelectorAll('.portfolio-list li').forEach(el => el.classList.remove('active'));
        document.getElementById('item-' + index).classList.add('active');
    }

    document.addEventListener("DOMContentLoaded", () => {
        document.getElementById("item-0").classList.add("active");
    });
</script>

<style>

.portfolio {
    max-width: 1000px;      
    margin: 0 auto;         
    font-family: Arial, sans-serif;


}

.portfolio-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;              
    align-items: start;
}

.portfolio-detail {
    background: #fff;
    border-radius: 8px;
    padding: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.portfolio-image img {
    width: 100%;
    max-height: 400px;     
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 12px;
}

/* Footer detail */
.portfolio-footer {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.portfolio-footer img {
    height: 32px;           
}

.portfolio-footer p {
    font-size: 14px;
    color: #444;
    line-height: 1.5;
    margin: 0;
}

.portfolio-sidebar h3 {
    font-size: 15px;
    margin-bottom: 10px;
    color: #333;
}

.portfolio-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.portfolio-list li {
    border-left: 3px solid transparent;
    padding: 8px 10px;
    margin-bottom: 4px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-radius: 4px;
    font-size: 14px;
    color: #444;
}

.portfolio-list li:hover {
    background: #f7f7f7;
}

.portfolio-list li.active {
    border-left: 3px solid orange;
    font-weight: bold;
    color: #ff6600;
    background: #fff5e6;
}

@media (max-width: 768px) {
    .portfolio-grid {
        grid-template-columns: 1fr;
    }

    .portfolio-sidebar {
        margin-top: 16px;
    }
}

</style>
