<x-layout.app>
    <section class="contact-page text-white mx-auto max-w-3xl mt-10 px-6 mb-5">
        <h1 class="text-4xl mb-6 text-pink-400 font-extrabold">Contactez-nous</h1>

        <p class="mb-6 text-lg text-gray-300">
            Une question, une suggestion ? Remplissez le formulaire ci-dessous ou contactez-nous directement.
        </p>

        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-lg">
            <h2 class="text-2xl mb-4 text-pink-300 font-semibold">Nos coordonnées</h2>
            <ul class="space-y-3 text-gray-300">
                <li><strong>Adresse :</strong> 12 rue du Cinéma, 75000 Paris</li>
                <li><strong>Téléphone :</strong> +33 01 23 45 67 89</li>
                <li><strong>Email :</strong> <a href="mailto:contact@cinehub.fr" class="text-pink-400 hover:underline">contact@cinehub.fr</a></li>
            </ul>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 mt-8 shadow-lg">
            <h2 class="text-2xl mb-4 text-pink-300 font-semibold">Formulaire de contact</h2>
            <form method="POST" action="/contact" class="space-y-6">
                <div>
                    <label class="block mb-2 font-medium text-gray-200" for="nom">Nom</label>
                    <input class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-400" type="text" id="nom" name="nom" placeholder="Votre nom" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium text-gray-200" for="prenom">Prénom</label>
                    <input class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-400" type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium text-gray-200" for="email">Email</label>
                    <input class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-400" type="email" id="email" name="email" placeholder="votre@email.com" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium text-gray-200" for="subject">Sujet</label>
                    <input class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-400" type="text" id="subject" name="subject" placeholder="Sujet de votre message" required>
                </div>

                <div>
                    <label class="block mb-2 font-medium text-gray-200" for="message">Message</label>
                    <textarea class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-400" id="message" name="message" rows="5" placeholder="Votre message..." required></textarea>
                </div>

                <div>
                    <button class="w-full p-3 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-lg transition duration-200" type="submit">Envoyer</button>
                </div>
            </form>
        </div>
    </section>
</x-layout.app>

