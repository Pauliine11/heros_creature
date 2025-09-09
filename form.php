<?php
    require_once 'partials/head.php';
?>

  <section id="contact" class="contact"> 
        <div class="container">
            <h2>Contactez <span>Nous !</span></h2>
            <form action="validForm.php" method="post">
                <div class="input-box">
                    <label for="email" name="email">Email :</label>
                    <input type="email" placeholder="Adresse email" name="email" required>
                </div>
                <div class="input-box">
                    <label for="name">Prénom :</label>
                    <input type="text" placeholder="Prénom" name="name" required>
                </div>
                <div class="input-box">
                    <label for="message">Message :</label>
                    <textarea name="message" id="" cols="30" rows="10" placeholder="Vôtre message :"></textarea>
                    <button type="submit">Envoyer le message</button>
                </div>
            </form>
        </div>
    </section>

<?php
    require_once 'partials/footer.php';
?>