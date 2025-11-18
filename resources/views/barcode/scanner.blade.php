@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Barcode Scanner
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625a1.125 1.125 0 011.125-1.125h7.5c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125M18.375 19.5v-12.75a1.125 1.125 0 00-1.125-1.125h-7.5c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125m9.75 0H21a.375.375 0 00.375-.375v-1.5a.375.375 0 00-.375-.375h-.75m0-9v10.5" />
                </svg>
                Quick Inventory Scanning
            </div>
        </div>
    </div>
@endsection

@section('content')
<div x-data="barcodeScanner()" x-init="initScanner()" class="space-y-6">
    <!-- Scanner Controls -->
    <div class="enterprise-card rounded-xl">
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Camera Scanner -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        Camera Scanner
                    </h3>
                    
                    <div class="relative">
                        <video x-ref="video" 
                               x-show="cameraActive"
                               class="w-full h-64 bg-gray-100 rounded-lg object-cover"
                               autoplay 
                               playsinline>
                        </video>
                        
                        <div x-show="!cameraActive" 
                             class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                                <p class="text-gray-600">Camera not active</p>
                            </div>
                        </div>
                        
                        <!-- Scanning overlay -->
                        <div x-show="scanning" 
                             class="absolute inset-0 bg-black bg-opacity-50 rounded-lg flex items-center justify-center">
                            <div class="text-white text-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white mx-auto mb-2"></div>
                                <p>Scanning...</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button @click="startCamera()" 
                                x-show="!cameraActive"
                                class="enterprise-btn-secondary flex-1">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.25l13.5 13.5M6.75 17.25L17.25 6.75" />
                            </svg>
                            Start Camera
                        </button>
                        
                        <button @click="stopCamera()" 
                                x-show="cameraActive"
                                class="enterprise-btn-danger flex-1">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l6 6m0-6l-6 6" />
                            </svg>
                            Stop Camera
                        </button>
                    </div>
                </div>
                
                <!-- Manual Entry -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                        </svg>
                        Manual Entry
                    </h3>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
                            <input x-model="manualBarcode" 
                                   @keyup.enter="processManualScan()"
                                   type="text" 
                                   class="enterprise-input" 
                                   placeholder="Enter or scan barcode">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Context</label>
                            <select x-model="scanContext" class="enterprise-input">
                                <option value="">General Scan</option>
                                <option value="inventory">Inventory Check</option>
                                <option value="job_card">Job Card</option>
                                <option value="purchase_order">Purchase Order</option>
                            </select>
                        </div>
                        
                        <button @click="processManualScan()" 
                                :disabled="!manualBarcode"
                                class="enterprise-btn w-full">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            Scan Product
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scan Results -->
    <div x-show="lastScanResult" class="enterprise-card rounded-xl">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Last Scan Result</h3>
            
            <template x-if="lastScanResult && lastScanResult.success">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-green-900" x-text="lastScanResult.data?.item?.name"></h4>
                            <div class="mt-2 grid grid-cols-2 gap-4 text-sm text-green-800">
                                <div>
                                    <span class="font-medium">Code:</span> 
                                    <span x-text="lastScanResult.data?.item?.code"></span>
                                </div>
                                <div>
                                    <span class="font-medium">Price:</span> 
                                    <span>LKR </span><span x-text="lastScanResult.data?.item?.selling_price"></span>
                                </div>
                                <div>
                                    <span class="font-medium">Stock:</span> 
                                    <span x-text="lastScanResult.data?.item?.current_stock"></span>
                                </div>
                                <div>
                                    <span class="font-medium">Category:</span> 
                                    <span x-text="lastScanResult.data?.item?.category"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            
            <template x-if="lastScanResult && !lastScanResult.success">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center space-x-3">
                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <div>
                            <h4 class="font-medium text-red-900">Scan Failed</h4>
                            <p class="text-sm text-red-800" x-text="lastScanResult.message"></p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Recent Scans -->
    <div class="enterprise-card rounded-xl">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Recent Scans</h3>
                <button @click="loadScanHistory()" class="enterprise-btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Refresh
                </button>
            </div>
            
            <div class="space-y-3">
                <template x-for="scan in recentScans" :key="scan.id">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                <span class="font-medium text-gray-900" x-text="scan.barcode_value"></span>
                                <span class="px-2 py-1 text-xs rounded-full"
                                      :class="scan.is_valid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                      x-text="scan.is_valid ? 'Valid' : 'Invalid'">
                                </span>
                            </div>
                            <p class="text-sm text-gray-600" x-text="new Date(scan.created_at).toLocaleString()"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900" x-text="scan.scanned_item?.name || 'Unknown'"></p>
                            <p class="text-xs text-gray-500" x-text="scan.scan_type"></p>
                        </div>
                    </div>
                </template>
                
                <div x-show="recentScans.length === 0" class="text-center py-8 text-gray-500">
                    No recent scans found
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function barcodeScanner() {
    return {
        cameraActive: false,
        scanning: false,
        manualBarcode: '',
        scanContext: '',
        lastScanResult: null,
        recentScans: [],
        stream: null,

        async initScanner() {
            await this.loadScanHistory();
        },

        async startCamera() {
            try {
                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: { 
                        facingMode: 'environment',
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    }
                });
                
                this.$refs.video.srcObject = this.stream;
                this.cameraActive = true;
                
                // Start barcode detection
                this.startBarcodeDetection();
            } catch (error) {
                console.error('Camera access failed:', error);
                alert('Could not access camera. Please check permissions.');
            }
        },

        stopCamera() {
            if (this.stream) {
                this.stream.getTracks().forEach(track => track.stop());
                this.stream = null;
            }
            this.cameraActive = false;
            this.scanning = false;
        },

        async startBarcodeDetection() {
            if ('BarcodeDetector' in window) {
                const barcodeDetector = new BarcodeDetector();
                const video = this.$refs.video;
                
                const detectBarcodes = async () => {
                    if (!this.cameraActive) return;
                    
                    try {
                        const barcodes = await barcodeDetector.detect(video);
                        if (barcodes.length > 0 && !this.scanning) {
                            this.processScan(barcodes[0].rawValue);
                        }
                    } catch (error) {
                        console.error('Barcode detection error:', error);
                    }
                    
                    if (this.cameraActive) {
                        requestAnimationFrame(detectBarcodes);
                    }
                };
                
                video.addEventListener('loadedmetadata', () => {
                    detectBarcodes();
                });
            } else {
                console.warn('BarcodeDetector not supported, manual entry only');
            }
        },

        async processScan(barcode) {
            if (!barcode || this.scanning) return;
            
            this.scanning = true;
            
            try {
                const response = await fetch('/api/barcode/scan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Authorization': 'Bearer ' + localStorage.getItem('auth_token')
                    },
                    body: JSON.stringify({
                        barcode: barcode,
                        context: this.scanContext || null
                    })
                });

                const result = await response.json();
                this.lastScanResult = result;
                
                if (result.success) {
                    this.showSuccessSound();
                    await this.loadScanHistory();
                } else {
                    this.showErrorSound();
                }
            } catch (error) {
                console.error('Scan processing failed:', error);
                this.lastScanResult = {
                    success: false,
                    message: 'Network error occurred'
                };
            } finally {
                this.scanning = false;
            }
        },

        async processManualScan() {
            if (!this.manualBarcode.trim()) return;
            
            await this.processScan(this.manualBarcode.trim());
            this.manualBarcode = '';
        },

        async loadScanHistory() {
            try {
                const response = await fetch('/api/barcode/history?per_page=10', {
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('auth_token')
                    }
                });
                
                const data = await response.json();
                this.recentScans = data.data || [];
            } catch (error) {
                console.error('Failed to load scan history:', error);
            }
        },

        showSuccessSound() {
            // Play success sound if available
            try {
                const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmEcBz2YzevCciQFl');
                audio.play();
            } catch (e) {}
        },

        showErrorSound() {
            // Play error sound if available
            try {
                const audio = new Audio('data:audio/wav;base64,UklGRv4CAABXQVZFZm10IBAAAAABAAEARKwAAIhYAQACABAAZGF0YdoCAAC4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4uLi4');
                audio.play();
            } catch (e) {}
        }
    };
}
</script>
@endsection