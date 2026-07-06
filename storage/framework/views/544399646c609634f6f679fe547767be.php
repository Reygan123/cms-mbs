<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="container grid px-6 mx-auto mt-8">
      <h4 class="mb-4 text-lg font-semibold text-gray-600">
        Our Team
      </h4>
  
      <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md h-auto">
        <form 
          action="<?php echo e(route('ourteam.update', $ourteam->id)); ?>" 
          method="POST" 
          enctype="multipart/form-data"
          class="px-4 py-3 bg-white rounded-lg shadow-md"
        >
          <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
            

        <label class="inline-flex items-center mt-3 mb-3">
          <input type="hidden" name="home" value="0">
          <input 
            type="checkbox" 
            name="home" 
            value="1" 
            class="form-checkbox h-5 w-5 text-green-600"
           value="<?php echo e(old('home', $ourteam->home)); ?>"
            <?php echo e(old('home', $ourteam->home) == '1' ? 'checked' : ''); ?>

          >
          <span class="ml-2 text-sm text-gray-700 font-semibold">Display on Home?</span>
        </label>
         
  
          
          <label class="block text-sm">
            <span class="text-gray-700 font-semibold">Departement</span>
            <select name="id_departement" class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md">
              <option value="">-- Pilih Departemen --</option>
              <?php $__currentLoopData = $departements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($dept->id); ?>" <?php echo e((old('id_departement', $ourteam->id_departement ) == $dept->id) ? 'selected' : ''); ?>>
                  <?php echo e($dept->name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </label>
  
          
          <label class="block text-sm mt-3">
            <span class="text-gray-700 font-semibold">Nama</span>
            <input
              name="name"
              value="<?php echo e(old('name', $ourteam->name)); ?>"
              type="text"
              class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md"
            />
          </label>
          <label class="block text-sm mt-3">
            <span class="text-gray-700 font-semibold">Title</span>
            <input
              name="title"
              value="<?php echo e(old('title', $ourteam->title)); ?>"
              type="text"
              class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md"
            />
          </label>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Phone</label>
              <input
                type="text"
                value="<?php echo e(old('phone', $ourteam->phone)); ?>"
                name="phone"
                class="mt-3 h-10 block w-full border-2 border-gray-300 rounded-md shadow-sm text-sm"
              />
            </div>
  
            <div>
              <label class="block text-sm font-medium text-gray-700">Email</label>
              <input
                type="email"
                value="<?php echo e(old('email', $ourteam->email)); ?>"
                name="email"
                class="mt-3 h-10 block w-full border-2 border-gray-300 rounded-md shadow-sm text-sm"
              />
            </div>
          </div>
  
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Facebook</label>
              <input name="fb" type="text" value="<?php echo e(old('fb', $ourteam->fb)); ?>" 
                class="mt-3 h-10 block w-full border-2 border-gray-300 rounded-md text-sm" />
            </div>
  
            <div>
              <label class="block text-sm font-medium text-gray-700">Instagram</label>
              <input name="ig" type="text" value="<?php echo e(old('ig', $ourteam->ig)); ?>"
                class="mt-3 h-10 block w-full border-2 border-gray-300 rounded-md text-sm" />
            </div>
  
            <div>
              <label class="block text-sm font-medium text-gray-700">TikTok</label>
              <input name="tiktok" type="text" value="<?php echo e(old('tiktok', $ourteam->tiktok)); ?>"
                class="mt-3 h-10 block w-full border-2 border-gray-300 rounded-md text-sm" />
            </div>
  
            <div>
              <label class="block text-sm font-medium text-gray-700">YouTube</label>
              <input name="yt" type="text" value="<?php echo e(old('yt', $ourteam->yt)); ?>"
                class="mt-3 h-10 block w-full border-2 border-gray-300 rounded-md text-sm" />
            </div>
          </div>
  
          
  
          <div class="flex gap-6 mt-6">
            
            <label for="dropzone-file" id="dropzone" 
                   class="relative flex flex-col items-center justify-center w-full h-48 md:h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition overflow-hidden">
              <div id="dropzone-default" class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                <svg aria-hidden="true" class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 16v-4m0 0l-3 3m3-3l3 3m0-6a4 4 0 014 4v1h2a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 012-2h2v-1a4 4 0 014-4z"/>
                </svg>
                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Drag and drop</span> a file here or click</p>
                <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 750kb)</p>
              </div>
              <img id="image-preview" src="#" alt="Preview Gambar" class="absolute inset-0 object-cover w-full h-full hidden" />
              <input id="dropzone-file" type="file" class="hidden" name="image" accept="image/*" onchange="previewImage(event)" />
            </label>
          
            
            <div class="w-2/3 flex items-center justify-center">
              <?php if(isset($ourteam) && $ourteam->image): ?>
                <img src="<?php echo e(asset('storage/' . $ourteam->image)); ?>" 
                     alt="Preview" 
                     class="w-full h-80 rounded-md shadow-md object-cover" />
              <?php else: ?>
                <span class="text-sm text-gray-400">Belum ada gambar</span>
              <?php endif; ?>
            </div>
          </div>

          
  
          
          <button
            type="submit"
            class="block w-auto px-4 py-2 mt-6 text-sm font-medium text-white hover:bg-gray-900  bg-primary rounded-lg transition-colors"
          >
            Save
          </button>
        </form>
      </div>
    </div>

    <script>
      function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        const defaultContent = document.getElementById('dropzone-default');
    
        if (input.files && input.files[0]) {
          const reader = new FileReader();
    
          reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            defaultContent.classList.add('hidden');
          };
    
          reader.readAsDataURL(input.files[0]);
        }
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
  <?php /**PATH C:\Project\pmb-unpas\MBS\sistem-mbs\resources\views/our_team/editOurteam.blade.php ENDPATH**/ ?>