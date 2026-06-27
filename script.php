<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <div class="container">
        <div class="model-container" id="model-container"></div>
        

     <!-- Three.js library and GLTFLoader -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.140.0/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.140.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.140.0/examples/js/controls/OrbitControls.js"></script>
<script>
    // Initialize the scene
    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#201f23');  // Set background color

    const camera = new THREE.PerspectiveCamera(75, 1, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.setSize(400, 400);  // Match container size

    // Enable gamma correction for better color output
    renderer.gammaOutput = true;
    renderer.gammaFactor = 2.2;

    // Append the renderer to the container
    document.getElementById('model-container').appendChild(renderer.domElement);

    // Adjust camera position to view the model from above
    camera.position.set(0, 13.5, 13.5);  // Move camera up and forward
    camera.lookAt(0, 0, 0);  // Look at the center of the scene

    // Add ambient light with lower intensity
    const ambientLight = new THREE.AmbientLight(0x404040, 1);  // Softer white light
    scene.add(ambientLight);

    // Add a directional light with moderate intensity
    const directionalLight = new THREE.DirectionalLight(0xffffff, 1.2);  // Slightly stronger light
    directionalLight.position.set(10, 30, 20);  // Adjusted position for balanced lighting
    directionalLight.castShadow = true;  // Enable shadow casting
    scene.add(directionalLight);

    // Create a GLTFLoader
    const loader = new THREE.GLTFLoader();

    let model;
    let rotationSpeed = 0.70; // Initial fast rotation speed

    // Load the GLTF model
    loader.load(
        'voxeldog/scene.gltf',
        function (gltf) {
            model = gltf.scene;
            model.scale.set(2, 2, 2);  // Adjust scale as needed

            // Enable shadow casting for model meshes
            model.traverse(function (child) {
                if (child.isMesh) {
                    child.castShadow = true;
                    child.receiveShadow = true;
                }
            });
            scene.add(model);
            console.log('Model successfully loaded');
        },
        undefined,
        function (error) {
            console.error('An error occurred:', error);
        }
    );

    // OrbitControls to handle rotation and zoom
    const controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;  // Enable damping for smooth control
    controls.dampingFactor = 0.25;
    controls.enableZoom = true;
    controls.enableRotate = true;
    controls.enablePan = false;  // Disable pan if not needed

    // Set the model to slow down after 3 seconds
    setTimeout(function () {
        rotationSpeed = 0.005;  // Slow down the rotation speed after 3 seconds
    }, 500);  // 500 milliseconds = 0.5 seconds

    // Animation loop
    function animate() {
        requestAnimationFrame(animate);

        if (model) {
            // Rotate model around Y-axis with current rotation speed
            model.rotation.y += rotationSpeed;
        }

        controls.update();  // Update the controls
        renderer.render(scene, camera);
    }
    animate();
</script>
</div>
</body>
</html>