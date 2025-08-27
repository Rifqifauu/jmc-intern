<div>
    <form class="contact-form" id="contactForm">
        <div style="text-align: center;">
            <h2>Hubungi <span class="basic-color">Kami</span></h2>
            <div class="underline basic-background"></div>
        </div>

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" placeholder="Masukkan nama">
            <div class="error" id="nameError">Nama minimal 3 karakter</div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email">
            <div class="error" id="emailError">Email tidak valid</div>
        </div>

        <div class="form-group">
            <label for="message">Pesan</label>
            <textarea id="message" name="message" rows="4" placeholder="Tulis pesan anda"></textarea>
            <div class="error" id="messageError">Pesan minimal 10 karakter</div>
        </div>

        <button type="submit" class="basic-background">Kirim</button>
    </form>

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        .contact-form {
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
            margin: 30px auto;
            font-family: Arial, sans-serif;
            overflow: hidden;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
            font-size: 14px;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        input:focus, textarea:focus {
            border-color: #ff7f50;
            outline: none;
        }
        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
            display: none;
        }
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
            color: white;
            background-color: #ff7f50;
        }
        button:hover {
            opacity: 0.85;
        }
        @media (max-width: 768px) {
            .contact-form {
                padding: 20px;
                margin: 20px auto;
            }
            label {
                font-size: 13px;
            }
            input, textarea {
                padding: 10px;
                font-size: 14px;
            }
            button {
                padding: 12px;
                font-size: 15px;
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('contactForm');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const messageInput = document.getElementById('message');

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                let valid = true;

                if (nameInput.value.trim().length < 3) {
                    document.getElementById('nameError').style.display = 'block';
                    valid = false;
                } else {
                    document.getElementById('nameError').style.display = 'none';
                }

                const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
                if (!emailInput.value.match(emailPattern)) {
                    document.getElementById('emailError').style.display = 'block';
                    valid = false;
                } else {
                    document.getElementById('emailError').style.display = 'none';
                }

                if (messageInput.value.trim().length < 10) {
                    document.getElementById('messageError').style.display = 'block';
                    valid = false;
                } else {
                    document.getElementById('messageError').style.display = 'none';
                }

                if (valid) {
                    alert('Form berhasil dikirim!');
                    form.reset();
                }
            });
        });
    </script>
</div>
