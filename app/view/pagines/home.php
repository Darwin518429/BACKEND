<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/index.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

<?php include __DIR__ . "/../layout/header.php";?>
    <main>
       <div>    <h3>BENVINGUT <?php echo htmlspecialchars($nomUser  ?? "Error")?></h1></div> 
        <div class="grupbts">
             
            <button class="btn-crear"> Crear <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB"
                    stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 16h28v44H8z" />
                    <path d="M14 12h28v44H14z" />
                    <path d="M20 8h22l12 12v36H20z" />
                    <path d="M42 8v12h12" fill="none" />
                    <path d="M26 30h20M26 36h20M26 42h20M26 48h20" fill="none" />
                </svg></button>
            <button class="btn-crear"> Crear
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="w-full h-full">
                    <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                    <path d="M14 22h36v8H14z" />
                    <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                </svg>
            </button>
        </div>

        <div class="contenidor_ext">
            <header class="barraInterior">
                <h3>Inici</h3>
                <div class="grupbts">
                    <input type="text">
                    <button>
                        <svg id="lupa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB"
                            stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="38" cy="26" r="18" />
                            <circle cx="38" cy="26" r="12" fill="none" />
                            <path d="M25 39L8 56" fill="none" stroke-width="6" />
                            <path d="M25 39L8 56" fill="none" stroke="#F4F0EB" stroke-width="2" />
                        </svg>
                    </button>
                </div>


            </header>

            <div id="scroll">
                <div class="ordenarGrid">
                    <!-- TARJETAS -->
                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 16h28v44H8z" />
                                <path d="M14 12h28v44H14z" />
                                <path d="M20 8h22l12 12v36H20z" />
                                <path d="M42 8v12h12" fill="none" />
                                <path d="M26 30h20M26 36h20M26 42h20M26 48h20" fill="none" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>


                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>


                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>


                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>


                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>


                    <div class="tarjeta">
                        <div class="tarjeta-icona">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 28V14a2 2 0 0 1 2-2h14l6 6h22a2 2 0 0 1 2 2v10" />
                                <path d="M14 22h36v8H14z" />
                                <path d="M6 28h52v24a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6z" />
                            </svg>
                        </div>
                        <div class="tarjeta-nom">NOM</div>
                    </div>




                </div>



            </div>

    </main>
    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>

    </footer>
</body>

</html>