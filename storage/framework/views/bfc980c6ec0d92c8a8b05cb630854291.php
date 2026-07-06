<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Departement']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Departement']); ?>

    <div class="p-5 flex items-center justify-center">
        <div class="w-full bg-white p-5 rounded-xl text-sm flex flex-col">
            <div class="w-full max-w-3xl mx-auto my-5">
                <!-- Stepper -->
                <div class="flex items-center justify-between">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center w-1/3">
                        <div class="w-10 h-10 rounded-full bg-[#5676ff] text-white flex items-center justify-center">1
                        </div>
                        <p class="mt-2 text-sm font-medium text-[#5676ff]">Informasi Fakultas</p>
                    </div>

                    <div class="flex-1 h-1 bg-[#5676ff] mx-2"></div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center w-1/3">
                        <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-700 flex items-center justify-center">2
                        </div>
                        <p class="mt-2 text-sm font-medium text-gray-700">Data Akademik</p>
                    </div>

                    <div class="flex-1 h-1 bg-gray-300 mx-2"></div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center w-1/3">
                        <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-700 flex items-center justify-center">3
                        </div>
                        <p class="mt-2 text-sm font-medium text-gray-700">Call To Acion</p>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <form
                action="<?php echo e(isset($faculty) ? route('faculty.update', $faculty->id) : route('faculty.store')); ?>"
                method="post"
                enctype="multipart/form-data"
                id="form-departement"
            >
                <?php echo csrf_field(); ?>
                <?php if(isset($faculty)): ?>
                    <?php echo method_field('PUT'); ?>
                <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-start">

                <div class="col-span-1 md:col-span-2 gap-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="flex flex-col gap-1 mb-5 md:col-span-2">
                            <label for="">Faculty Name</label>
                            <input type="text" name="name" value="<?php echo e($faculty->name ?? ''); ?>"
                                class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div>
                                    <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="flex flex-col gap-1 mb-5">
                            <label for="akreditasi">Akreditasi</label>
                            <select name="akreditasi"
                                class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-select border-gray-300 border-2 p-2 rounded-md">
                              <option value="<?php echo e($faculty->akreditasi ?? ''); ?>">-- Pilih Akreditasi --</option>
                              <option value="Unggul">Unggul</option>
                              <option value="Baik Sekali">Baik Sekali</option>
                              <option value="Baik">Baik</option>
                            </select>
                            <?php $__errorArgs = ['akreditasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                              <div>
                                <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                              </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                          </div>

                    </div>
                    <div class="flex flex-col gap-1 mb-5">
                        <label for="">Tagline Faculty</label>
                        <input type="text" name="tagline" value="<?php echo e($faculty->tagline ?? ''); ?>"
                            class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                        <?php $__errorArgs = ['tagline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div>
                                <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="flex flex-col gap-1 mb-5">
                            <label for="instagram">Instagram</label>
                            <input type="text" name="instagram" value="<?php echo e($faculty->instagram ?? ''); ?>"
                                class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                            <?php $__errorArgs = ['instagram'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div>
                                    <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="flex flex-col gap-1 mb-5">
                            <label for="tiktok">Tiktok</label>
                            <input type="text" name="tiktok" value="<?php echo e($faculty->tiktok ?? ''); ?>"
                                class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                            <?php $__errorArgs = ['tiktok'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div>
                                    <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="flex flex-col gap-1 mb-5">
                            <label for="facebook">Facebook</label>
                            <input type="text" name="facebook" value="<?php echo e($faculty->facebook ?? ''); ?>"
                                class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                            <?php $__errorArgs = ['facebook'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div>
                                    <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="flex flex-col gap-1 mb-5">
                            <label for="youtube">Youtube Chanel</label>
                            <input type="text" name="youtube" value="<?php echo e($faculty->youtube ?? ''); ?>"
                                class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                            <?php $__errorArgs = ['youtube'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div>
                                    <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 mb-5">
                        <label for="title1">Title</label>
                        <input type="text" name="title1" value="<?php echo e($faculty->title1 ?? ''); ?>"
                            class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                        <?php $__errorArgs = ['title1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div>
                                <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="flex flex-col gap-1 mb-5">
                        <label for="description1">Decription</label>
                        <textarea name="description1" id="description" class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md"><?php echo e($faculty->description1 ?? ''); ?></textarea>
                        <?php $__errorArgs = ['description1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div>
                                <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                </div>

                <div class="col-span-1">
                    <div class="flex flex-col gap-1 mb-5 items-start">
                        <span class="text-xs p-2 bg-[#5676ff] text-white rounded-full my-5">Color Guide Departement</span>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="">
                                <label for="color" class="text-xs text-gray-700 mb-2">Primary Color</label>

                                <div class="flex items-center gap-3">
                                    <input
                                        id="color"
                                        type="color"
                                        name="color1"
                                        value="<?php echo e($faculty->color1 ?? '#4197CB'); ?>"
                                        oninput="document.getElementById('color-preview').textContent = this.value"
                                        class="w-8 cursor-pointer rounded-md focus:outline-none"
                                    />
                                    <span id="color-preview" class="text-sm font-mono text-gray-800">
                                        <?php echo e(old('color1', '#4197CB')); ?>

                                    </span>
                                </div>

                                <?php $__errorArgs = ['color1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="bg-red-100 border border-red-300 text-red-700 text-sm rounded-md px-3 py-2 mt-2">
                                        <i><?php echo e($message); ?></i>
                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="">
                                <label for="color" class="text-xs text-gray-700 mb-2">Primary Color</label>

                                <div class="flex items-center gap-3">
                                    <input
                                        id="color"
                                        type="color"
                                        name="color2"
                                        value="<?php echo e($faculty->color2 ?? '#4197CB'); ?>"
                                        oninput="document.getElementById('color-preview').textContent = this.value"
                                        class="w-8 cursor-pointer rounded-md focus:outline-none"
                                    />
                                    <span id="color-preview" class="text-sm font-mono text-gray-800">
                                        <?php echo e(old('color2', '#4197CB')); ?>

                                    </span>
                                </div>

                                <?php $__errorArgs = ['color2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="bg-red-100 border border-red-300 text-red-700 text-sm rounded-md px-3 py-2 mt-2">
                                        <i><?php echo e($message); ?></i>
                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 mb-5">
                        <label for="title1">Image (Max: 1MB)</label>
                        <div class="relative w-full h-40 border-2 border-dashed rounded-md flex items-center justify-center bg-gray-50 overflow-hidden">
                            <input
                                type="file"
                                name="image1"
                                id="image1"
                                accept="image/*"
                                onchange="previewImage(event)"
                                class="absolute inset-0 opacity-0 cursor-pointer z-10"
                            />

                            <!-- Preview Gambar -->
                            <img
                                id="image-preview"
                                src="<?php echo e(old('image1') ? asset('storage/facultys-image/' . old('image1')) : (isset($faculty) && $faculty->image1 ? asset('storage/' . $faculty->image1) : '#')); ?>"
                                alt="Preview"
                                class="absolute inset-0 w-full h-full object-cover <?php echo e((isset($faculty) && $faculty->image1) ? '' : 'hidden'); ?> z-0 rounded-md"
                            />

                            <!-- Tombol Hapus -->
                            <button
                                id="remove-btn"
                                type="button"
                                onclick="removeImage()"
                                class="hidden absolute top-1 right-1 bg-red-600 text-white text-xs px-2 py-1 rounded z-20"
                            >
                                Hapus
                            </button>

                            <!-- Text Default -->
                            <span id="upload-text" class="text-gray-400 z-0 text-center px-2 <?php echo e((isset($faculty) && $faculty->image1) ? 'hidden' : ''); ?>">
                                Klik untuk pilih gambar
                            </span>
                        </div>

                        <?php $__errorArgs = ['image1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-sm mt-2"><i><?php echo e($message); ?></i></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="flex flex-col gap-1 mb-5">
                        <label for="yt_id">ID Youtube Vidio</label>
                        <input type="text" name="yt_id" value="<?php echo e($faculty->yt_id ?? ''); ?>"
                            class="block w-full mt-1 text-sm focus:border-[#5676ff] focus:outline-none focus:shadow-outline-purple form-input border-gray-300 border-2 p-2 rounded-md" />
                        <?php $__errorArgs = ['yt_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div>
                                <small class="text-red-500"><i><?php echo e($message); ?></i></small>
                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <select name="id_team" class="select2 w-full" id="id_team">
                        <option value="">-- Pilih Ketua --</option>
                        <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($team->id); ?>" <?php if(old('id_team', $faculty->id_team ?? '') == $team->id): echo 'selected'; endif; ?>><?php echo e($team->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>



                </div>
            </div>
            <div class="flex items-center justify-end my-5">
                <button class="py-3 px-5 bg-[#5676ff] text-white rounded-xl" type="button" onclick="confirmSubmit()">Next</button>
            </div>
            </form>
        </div>
    </div>


    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "-- Pilih Ketua --",
                allowClear: true
            });
        });
    </script>


    <script>
        $(document).ready(function () {
            $('#team_id').select2({
                minimumResultsForSearch: 2,
                placeholder: "Pilih Ketua Fakultas",
                allowClear: true
            });
        });
    </script>

    <script>
        function previewImage(event) {
            const fileInput = event.target;
            const preview = document.getElementById('image-preview');
            const removeBtn = document.getElementById('remove-btn');
            const uploadText = document.getElementById('upload-text');

            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    removeBtn.classList.remove('hidden');
                    uploadText.classList.add('hidden');
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        }

        function removeImage() {
            const fileInput = document.getElementById('image');
            const preview = document.getElementById('image-preview');
            const removeBtn = document.getElementById('remove-btn');
            const uploadText = document.getElementById('upload-text');

            fileInput.value = '';
            preview.src = '#';
            preview.classList.add('hidden');
            removeBtn.classList.add('hidden');
            uploadText.classList.remove('hidden');
        }
    </script>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        const imgPreview = document.getElementById('image-preview');
        const uploadText = document.getElementById('upload-text');
        const removeBtn = document.getElementById('remove-btn');

        if (file) {
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                imgPreview.classList.remove('hidden');
                uploadText.classList.add('hidden');
                removeBtn.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        document.getElementById('image1').value = '';
        const imgPreview = document.getElementById('image-preview');
        imgPreview.src = '#';
        imgPreview.classList.add('hidden');
        document.getElementById('upload-text').classList.remove('hidden');
        document.getElementById('remove-btn').classList.add('hidden');
    }
    </script>


<script>
    function confirmSubmit() {
        Swal.fire({
            title: 'Simpan Data?',
            text: "Pastikan semua data sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan',
            cancelButtonText: 'Batal',
            buttonsStyling: false, // ini penting!
            customClass: {
                confirmButton: 'bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700',
                cancelButton: 'bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 ml-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-departement').submit();
            }
        });
    }
</script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH C:\Project\pmb-unpas\MBS\sistem-mbs\resources\views/faculty/step1.blade.php ENDPATH**/ ?>