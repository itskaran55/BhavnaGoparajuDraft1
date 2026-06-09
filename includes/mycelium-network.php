<section id="mycelium-network" class="relative min-h-screen py-24 px-4 md:px-12 bg-gradient-to-b from-[#F7F5F0] via-[#EFECE6] to-[#F7F5F0] overflow-hidden font-['Poppins',_sans-serif]">
    
    <div class="absolute inset-y-0 left-1/3 w-[1px] bg-[#2C3E2B]/5 hidden lg:block"></div>
    <div class="absolute inset-y-0 left-2/3 w-[1px] bg-[#2C3E2B]/5 hidden lg:block"></div>

    <div class="max-w-7xl mx-auto relative z-10 flex flex-col min-h-[90vh]">
        
        <div class="max-w-3xl mb-12" data-aos="fade-up" data-aos-duration="1000">
            <div class="inline-flex items-center gap-2 mb-4 px-3 py-1 rounded-full border border-[#8B3E2F]/20 bg-[#8B3E2F]/5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#8B3E2F] animate-pulse"></span>
                <span class="text-[10px] tracking-[0.3em] uppercase text-[#8B3E2F] font-semibold">Systemic Visualization</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-light text-[#1C281A] tracking-tight leading-tight mb-4">
                Using the <span class="font-normal italic font-serif text-[#8B3E2F]">Map.</span>
            </h2>
            <p class="text-sm text-[#1C281A]/70 leading-relaxed font-light tracking-wide max-w-2xl">
                <strong class="font-semibold text-[#8B3E2F]">Start with what inspires you.</strong> The Mycelium Map is focused on process and relationships. The nodules are non-hierarchical and interrelated, building off each other to support complex policy, movement, and relationship-building.
            </p>
        </div>

        <div class="relative w-full flex-grow h-[650px] sm:h-[750px] md:h-[850px] border border-[#2C3E2B]/10 bg-white/50 backdrop-blur-md rounded-2xl overflow-hidden shadow-[0_25px_60px_-30px_rgba(44,62,43,0.04)] cursor-grab active:cursor-grabbing select-none">
            
            <canvas id="liveMyceliumMapCanvas" class="absolute inset-0 w-full h-full"></canvas>

            <div class="absolute bottom-4 left-4 right-4 md:right-auto bg-[#1C281A]/90 text-[#f4f1ea] backdrop-blur-md px-4 py-3 rounded-xl flex items-center gap-3 shadow-md pointer-events-none transition-opacity duration-500" id="mapHud">
                <i data-lucide="info" class="w-4 h-4 text-[#E6C594] shrink-0"></i>
                <p class="text-[11px] tracking-wide font-light">
                    <span>Scroll or pinch to Zoom. Drag workspace canvas grid to Pan. Hover on nodules to inspect.</span>
                </p>
            </div>

            <div id="nodeMetaPanel" class="absolute top-4 right-4 max-w-xs bg-white/95 border border-[#2C3E2B]/15 p-5 rounded-xl shadow-lg backdrop-blur-md transform translate-x-80 opacity-0 transition-all duration-500 ease-out z-20 pointer-events-none">
                <h4 id="panelNodeTitle" class="text-sm font-semibold tracking-wide mb-1 transition-colors duration-300">Nodule Area</h4>
                <div id="panelNodeBadge" class="inline-block text-[9px] tracking-widest uppercase px-2 py-0.5 rounded font-medium mb-3">Category</div>
                <p class="text-[11px] text-[#1C281A]/70 font-light leading-relaxed">This nodule acts as a non-hierarchical relationship anchor within the dynamic ecosystem layout framework.</p>
            </div>

        </div>

        <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-center sm:text-left opacity-40">
            <span class="text-[10px] tracking-[0.2em] uppercase font-medium text-[#1C281A]">California Landscape Stewardship Network Mycelium Map</span>
            <span class="text-[9px] font-mono font-bold text-[#1C281A]">v1.0.2 / 21st Century Stewards</span>
        </div>

    </div>
</section>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const mapCanvas = document.getElementById('liveMyceliumMapCanvas');
    const mctx = mapCanvas.getContext('2d');
    
    let nodules = [];
    let currentlyHoveredNodule = null;

    // Viewport Matrix Transforms Matrix Variables
    let transformScale = 1.0;
    let transformOffset = { x: 0, y: 0 };
    let isPanningWorkspace = false;
    let panStartCoordinates = { x: 0, y: 0 };
    let initialPinchDistance = null;

    // Strict Pristine Reference Dataset Mapping Nodes
    const mapNodesDataset = [
        { id: "climate", text: "Climate change goals", group: "advocacy", color: "#459B5F", px: 0.46, py: 0.15 },
        { id: "ej_alignment", text: "EJ alignment & amplification", group: "advocacy", color: "#459B5F", px: 0.32, py: 0.20 },
        { id: "advocacy_build", text: "Advocacy: building the movement", group: "advocacy", color: "#3B8250", px: 0.44, py: 0.28 },
        { id: "coled_funder", text: "Co-led funder forums", group: "advocacy", color: "#459B5F", px: 0.58, py: 0.22 },
        { id: "educating_peers", text: "Educating peers & colleagues", group: "advocacy", color: "#459B5F", px: 0.62, py: 0.29 },
        { id: "agency_stakeholder", text: "Agency & stakeholder action", group: "advocacy", color: "#459B5F", px: 0.78, py: 0.24 },
        { id: "up_to", text: "What are you up to?", group: "advocacy", color: "#459B5F", px: 0.56, py: 0.13 },
        { id: "30x30", text: "30x30", group: "advocacy", color: "#3B8250", px: 0.35, py: 0.31 },
        { id: "landback", text: "#landback", group: "advocacy", color: "#3B8250", px: 0.42, py: 0.38 },

        { id: "gather_perspectives", text: "Gather others' perspectives on bright spots", group: "discovery", color: "#4A8AC4", px: 0.16, py: 0.28 },
        { id: "reflecting_spots", text: "Reflecting bright spots", group: "discovery", color: "#4A8AC4", px: 0.26, py: 0.36 },
        { id: "fruiting_bodies", text: "Fruiting bodies / systemic changes", group: "discovery", color: "#2F6BA1", px: 0.41, py: 0.48 },
        { id: "table_with_me", text: "You are at this table with me", group: "discovery", color: "#459B5F", px: 0.58, py: 0.38 },

        { id: "strategies", text: "Strategies", group: "ways", color: "#984C9D", px: 0.18, py: 0.53 },
        { id: "building_power", text: "Building power: history is medicine", group: "ways", color: "#833888", px: 0.34, py: 0.57 },
        { id: "agency_truth", text: "Agency truth sessions", group: "ways", color: "#984C9D", px: 0.22, py: 0.66 },
        { id: "ways_of_being", text: "Ways of being", group: "ways", color: "#984C9D", px: 0.32, py: 0.72 },

        { id: "guide_questions", text: "Guide to inquiry questions", group: "roots", color: "#D97236", px: 0.68, py: 0.47 },
        { id: "individual_inquiry", text: "Individual inquiry", group: "roots", color: "#D97236", px: 0.72, py: 0.55 },
        { id: "free_space", text: "Free space of inquiry", group: "roots", color: "#D97236", px: 0.84, py: 0.40 },
        { id: "substrate", text: "Substrate", group: "roots", color: "#C05F25", px: 0.64, py: 0.63 },
        { id: "reading_list", text: "Reading list", group: "roots", color: "#E09E43", px: 0.48, py: 0.74 },
        { id: "acknowledgments", text: "Acknowledgments", group: "roots", color: "#E09E43", px: 0.82, py: 0.68 },
        { id: "creative_commons", text: "Creative commons sharing ethics", group: "roots", color: "#E09E43", px: 0.78, py: 0.78 },
        { id: "end_notes", text: "End notes", group: "roots", color: "#E09E43", px: 0.60, py: 0.82 }
    ];

    // Connectivity Architecture Registry Dataset
    const mapConnectionsDataset = [
        { from: "advocacy_build", to: "climate" }, { from: "advocacy_build", to: "ej_alignment" },
        { from: "advocacy_build", to: "30x30" }, { from: "advocacy_build", to: "landback" },
        { from: "advocacy_build", to: "coled_funder" }, { from: "advocacy_build", to: "educating_peers" },
        { from: "educating_peers", to: "agency_stakeholder" }, { from: "coled_funder", to: "up_to" },
        { from: "gather_perspectives", to: "reflecting_spots" }, { from: "reflecting_spots", to: "fruiting_bodies" },
        { from: "fruiting_bodies", to: "table_with_me" }, { from: "table_with_me", to: "guide_questions" },
        { from: "strategies", to: "building_power" }, { from: "building_power", to: "agency_truth" },
        { from: "building_power", to: "ways_of_being" }, { from: "ways_of_being", to: "substrate" },
        { from: "guide_questions", to: "individual_inquiry" }, { from: "guide_questions", to: "free_space" },
        { from: "individual_inquiry", to: "substrate" }, { from: "substrate", to: "reading_list" },
        { from: "substrate", to: "acknowledgments" }, { from: "acknowledgments", to: "creative_commons" },
        { from: "acknowledgments", to: "end_notes" },
        { from: "fruiting_bodies", to: "building_power" }, { from: "advocacy_build", to: "fruiting_bodies" }
    ];

    function setupNetworkDimensions() {
        const dpr = window.devicePixelRatio || 1;
        const w = mapCanvas.parentElement.offsetWidth;
        const h = mapCanvas.parentElement.offsetHeight;
        
        mapCanvas.width = w * dpr;
        mapCanvas.height = h * dpr;
        mctx.scale(dpr, dpr);

        nodules = mapNodesDataset.map(node => {
            let computedX = node.px * w;
            let computedY = node.py * h;

            // Handle tighter dimensions gracefully on smaller mobile viewports
            if (w < 640) {
                computedX = 0.05 * w + node.px * 0.9 * w;
                computedY = 0.05 * h + node.py * 0.9 * h;
            }

            return {
                ...node,
                x: computedX,
                y: computedY,
                r: w < 640 ? 7 : 11 // Scaled up node diameter
            };
        });
    }

    function runNetworkEngineLoop() {
        const w = mapCanvas.width / (window.devicePixelRatio || 1);
        const h = mapCanvas.height / (window.devicePixelRatio || 1);
        mctx.clearRect(0, 0, w, h);

        mctx.save();
        // Inject Dynamic Pan and Scale Transformations Natively
        mctx.translate(transformOffset.x, transformOffset.y);
        mctx.scale(transformScale, transformScale);

        // --- PHASE 1: Curved Connection Trace Rendering ---
        mapConnectionsDataset.forEach(conn => {
            const nodeFrom = nodules.find(n => n.id === conn.from);
            const nodeTo = nodules.find(n => n.id === conn.to);

            if (nodeFrom && nodeTo) {
                mctx.beginPath();
                mctx.moveTo(nodeFrom.x, nodeFrom.y);
                
                let controlX = (nodeFrom.x + nodeTo.x) / 2 + 15;
                let controlY = (nodeFrom.y + nodeTo.y) / 2 - 15;
                
                mctx.quadraticCurveTo(controlX, controlY, nodeTo.x, nodeTo.y);
                
                if (currentlyHoveredNodule && (currentlyHoveredNodule.id === conn.from || currentlyHoveredNodule.id === conn.to)) {
                    mctx.strokeStyle = '#8B3E2F';
                    mctx.lineWidth = 2.5 / transformScale; 
                } else {
                    mctx.strokeStyle = 'rgba(44, 62, 43, 0.1)';
                    mctx.lineWidth = 1.0 / transformScale;
                }
                mctx.stroke();
            }
        });

        // --- PHASE 2: Core Nodule & Text Label Typography Rendering ---
        nodules.forEach(n => {
            mctx.beginPath();
            mctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
            mctx.fillStyle = n.color;
            mctx.fill();

            // Inner Center High Contrast Pin
            mctx.beginPath();
            mctx.arc(n.x, n.y, n.r * 0.4, 0, Math.PI * 2);
            mctx.fillStyle = '#ffffff';
            mctx.fill();

            // Base font configuration scale
            let baseFontSize = w < 640 ? 11 : 13;
            mctx.font = `600 ${baseFontSize}px 'Poppins', sans-serif`;
            mctx.fillStyle = '#1C281A';
            
            if (currentlyHoveredNodule && currentlyHoveredNodule.id === n.id) {
                mctx.font = `700 ${baseFontSize + 1}px 'Poppins', sans-serif`;
                mctx.fillStyle = '#8B3E2F';
                
                mctx.beginPath();
                mctx.arc(n.x, n.y, n.r + 6, 0, Math.PI * 2);
                mctx.strokeStyle = 'rgba(139, 62, 47, 0.25)';
                mctx.lineWidth = 1.8 / transformScale;
                mctx.stroke();
            }

            // DYNAMIC DIRECTION ENGINE: Switches path orientation dynamically to eliminate overlaps
            let alignRightSide = n.x < (w / 2);
            let textOffset = alignRightSide ? -18 : 18;
            
            // Core adjustments matching manual reference positioning tags
            if (n.id === "table_with_me" || n.id === "coled_funder" || n.id === "educating_peers") {
                alignRightSide = false;
                textOffset = 18;
            }
            if (n.id === "climate" || n.id === "advocacy_build") {
                alignRightSide = true;
                textOffset = -18;
            }

            mctx.textAlign = alignRightSide ? "right" : "left";
            mctx.fillText(n.text, n.x + textOffset, n.y + 4.5);
        });

        mctx.restore();
        requestAnimationFrame(runNetworkEngineLoop);
    }

    // --- PHASE 3: Vector Math Coordinate Transformer ---
    function transformScreenToCanvasSpace(screenX, screenY) {
        const rect = mapCanvas.getBoundingClientRect();
        return {
            x: (screenX - rect.left - transformOffset.x) / transformScale,
            y: (screenY - rect.top - transformOffset.y) / transformScale
        };
    }

    // --- PHASE 4: Infinite Zoom & Pan Event Observers ---
    mapCanvas.addEventListener('mousedown', (e) => {
        isPanningWorkspace = true;
        panStartCoordinates = { x: e.clientX - transformOffset.x, y: e.clientY - transformOffset.y };
    });

    mapCanvas.addEventListener('mousemove', (e) => {
        if (isPanningWorkspace) {
            transformOffset.x = e.clientX - panStartCoordinates.x;
            transformOffset.y = e.clientY - panStartCoordinates.y;
            return;
        }

        // Active hover target identification
        const canvasSpaceMouse = transformScreenToCanvasSpace(e.clientX, e.clientY);
        const targetHover = nodules.find(n => Math.hypot(n.x - canvasSpaceMouse.x, n.y - canvasSpaceMouse.y) < n.r + 14);
        
        if (targetHover !== currentlyHoveredNodule) {
            currentlyHoveredNodule = targetHover;
            triggerUIMetaOverlay(targetHover);
        }
    });

    // Zoom-in & Zoom-out Wheel Observer Logic
    mapCanvas.addEventListener('wheel', (e) => {
        e.preventDefault();
        const zoomIntensity = 0.08;
        const previousScale = transformScale;
        
        // Bounding limits to lock macro zoom distortion paths
        if (e.deltaY < 0) {
            transformScale = Math.min(transformScale + zoomIntensity, 2.5);
        } else {
            transformScale = Math.max(transformScale - zoomIntensity, 0.5);
        }

        const rect = mapCanvas.getBoundingClientRect();
        const mouseX = e.clientX - rect.left;
        const mouseY = e.clientY - rect.top;

        // Reposition offset arrays smoothly around mouse cursor pivot points
        transformOffset.x = mouseX - (mouseX - transformOffset.x) * (transformScale / previousScale);
        transformOffset.y = mouseY - (mouseY - transformOffset.y) * (transformScale / previousScale);
    }, { passive: false });

    function terminatePanState() {
        isPanningWorkspace = false;
    }
    mapCanvas.addEventListener('mouseup', terminatePanState);
    mapCanvas.addEventListener('mouseleave', terminatePanState);

    // --- PHASE 5: Touch Gestures & Pinch Navigation Compatibility Tracking ---
    mapCanvas.addEventListener('touchstart', (e) => {
        if (e.touches.length === 1) {
            isPanningWorkspace = true;
            panStartCoordinates = { x: e.touches[0].clientX - transformOffset.x, y: e.touches[0].clientY - transformOffset.y };
        } else if (e.touches.length === 2) {
            isPanningWorkspace = false;
            initialPinchDistance = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
        }
    });

    mapCanvas.addEventListener('touchmove', (e) => {
        if (isPanningWorkspace && e.touches.length === 1) {
            transformOffset.x = e.touches[0].clientX - panStartCoordinates.x;
            transformOffset.y = e.touches[0].clientY - panStartCoordinates.y;
            
            // Check touch hover targets cleanly inside panning states
            const canvasSpaceTouch = transformScreenToCanvasSpace(e.touches[0].clientX, e.touches[0].clientY);
            const targetHover = nodules.find(n => Math.hypot(n.x - canvasSpaceTouch.x, n.y - canvasSpaceTouch.y) < n.r + 20);
            if (targetHover !== currentlyHoveredNodule) {
                currentlyHoveredNodule = targetHover;
                triggerUIMetaOverlay(targetHover);
            }
        } else if (e.touches.length === 2 && initialPinchDistance) {
            e.preventDefault();
            const currentPinchDistance = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
            const touchScaleFactor = currentPinchDistance / initialPinchDistance;
            
            transformScale = Math.max(0.5, Math.min(transformScale * touchScaleFactor, 2.5));
            initialPinchDistance = currentPinchDistance;
        }
    }, { passive: false });

    mapCanvas.addEventListener('touchend', () => {
        isPanningWorkspace = false;
        initialPinchDistance = null;
    });

    // --- PHASE 6: Meta Descriptor Drawer Panel Engine ---
    const metaPanel = document.getElementById('nodeMetaPanel');
    const panelTitle = document.getElementById('panelNodeTitle');
    const panelBadge = document.getElementById('panelNodeBadge');

    function triggerUIMetaOverlay(nodeObject) {
        if (!nodeObject) {
            metaPanel.classList.add('translate-x-80', 'opacity-0');
            return;
        }

        panelTitle.innerText = nodeObject.text;
        panelTitle.style.color = nodeObject.color;
        panelBadge.innerText = nodeObject.group;
        panelBadge.style.backgroundColor = `${nodeObject.color}15`;
        panelBadge.style.color = nodeObject.color;

        metaPanel.classList.remove('translate-x-80', 'opacity-0');
    }

    // Run Setup Metrics Hook Loops
    window.addEventListener('resize', setupNetworkDimensions);
    setupNetworkDimensions();
    runNetworkEngineLoop();
</script>