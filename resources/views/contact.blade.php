@extends('layout')

@section('title', 'Contact')

@section('content')

<section id="contact-hero">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1>Contactez-nous</h1>
        <p>Nous sommes à votre écoute pour toute question, suggestion ou demande d’information.</p>
    </div>
</section>

<div class="contact-section">
    <div class="contact-container">
        <h2>Envoyez-nous un message</h2>

        <div class="form-wrapper">
            <div class="contact-form">
                @if (session('success'))
                    <div class="success-message">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <label for="nom">Nom complet</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom') }}" placeholder="Entrez votre nom" required>

                    <label for="email">Adresse e-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="exemple@email.com" required>

                    <label for="phone">Téléphone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+241 06 00 00 00">

                    <label for="message">Message</label>
                    <textarea name="message" id="message" rows="5" placeholder="Votre message ici..." required>{{ old('message') }}</textarea>

                    <button type="submit" class="submit-btn">Envoyer</button>
                </form>
            </div>

            <div class="contact-infos">
                <h3>Nos contacts</h3>

                <ul>
                    <li><span>📞</span> +241 06 00 00 00</li>
                    <li><span>✉️</span> contact@sasi.com</li>
                    <li><span>🏢</span> 123 Rue de l'Entreprise, Libreville, Gabon</li>
                    <li><span>💼</span> serviceclient@sasi.com</li>
                    <li><span>⏰</span> Lun-Ven 9h-18h</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
/* 🎨 SECTION HERO */
#contact-hero {
    background: linear-gradient(135deg, #0077b6, #00b4d8);
    color: white;
    text-align: center;
    padding: 6rem 1rem 5rem;
}
#contact-hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
}
#contact-hero p {
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto;
    opacity: 0.9;
}

/* 🌟 SECTION PRINCIPALE */
.contact-section {
    background-color: #f8fafc;
    padding: 4rem 1rem;
}
.contact-container {
    max-width: 1100px;
    margin: 0 auto;
    background: #fff;
    border-radius: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 3rem;
}
.contact-container h2 {
    text-align: center;
    color: #0077b6;
    font-size: 2rem;
    margin-bottom: 2.5rem;
    font-weight: 700;
}

/* 🧭 STRUCTURE */
.form-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}
@media (max-width: 1024px) {
    .form-wrapper {
        gap: 2rem;
    }
}
@media (max-width: 900px) {
    .form-wrapper {
        grid-template-columns: 1fr;
    }
}

/* 📝 FORMULAIRE */
.contact-form label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.4rem;
    color: #1e293b;
}
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 0.9rem 1rem;
    margin-bottom: 1.5rem;
    border: 1px solid #cbd5e1;
    border-radius: 0.6rem;
    background-color: #f9fafb;
    font-size: 1rem;
    color: #1e293b;
    transition: all 0.3s ease;
}
.contact-form input:focus,
.contact-form textarea:focus {
    border-color: #0077b6;
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(0,119,182,0.2);
    outline: none;
}

/* 🚀 BOUTON */
.submit-btn {
    display: inline-block;
    width: 100%;
    background: linear-gradient(135deg, #0077b6, #00b4d8);
    color: white;
    border: none;
    border-radius: 0.8rem;
    padding: 1rem;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: 0.3s ease;
}
.submit-btn:hover {
    background: linear-gradient(135deg, #005f91, #0096c7);
    transform: translateY(-2px);
}

/* ✅ MESSAGE DE SUCCÈS */
.success-message {
    background-color: #dcfce7;
    border: 1px solid #86efac;
    color: #166534;
    padding: 0.8rem;
    border-radius: 0.5rem;
    text-align: center;
    margin-bottom: 1rem;
}

/* 💼 INFOS CONTACT */
.contact-infos {
    background: linear-gradient(135deg, #00b4d8, #0096c7);
    color: white;
    border-radius: 1rem;
    padding: 2rem;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.contact-infos h3 {
    font-size: 1.8rem;
    text-align: center;
    margin-bottom: 1.5rem;
    font-weight: 700;
}
.contact-infos ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.contact-infos li {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    font-size: 1.1rem;
    flex-wrap: wrap;
}
.contact-infos li span {
    font-size: 1.5rem;
    margin-right: 0.8rem;
}

/* 📱 RESPONSIVE MOBILE */
@media (max-width: 600px) {
    #contact-hero h1 {
        font-size: 2rem;
    }
    #contact-hero p {
        font-size: 1rem;
        padding: 0 1rem;
    }
    .contact-container {
        padding: 1.5rem;
        border-radius: 1rem;
    }
    .contact-infos {
        text-align: center;
    }
    .contact-infos li {
        justify-content: center;
        font-size: 1rem;
    }
    .contact-infos li span {
        margin-right: 0.5rem;
    }
    .submit-btn {
        font-size: 1rem;
        padding: 0.9rem;
    }
}
</style>

@endsection
