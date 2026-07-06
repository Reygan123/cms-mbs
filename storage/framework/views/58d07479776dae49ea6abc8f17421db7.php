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
      <?php if(isset($sideBanner)): ?>
        Update Side Banner
      <?php else: ?>
        Create Side Banner
      <?php endif; ?>
    </h4>

    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md h-auto">

        
      <?php if($errors->any()): ?>
        <div class="mb-4 p-3 rounded-md bg-red-100 text-red-700">
          <ul class="list-disc pl-5 text-sm">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      <?php endif; ?>
      
      <form
        action="<?php echo e(isset($sideBanner) ? route('sideBanner.update', $sideBanner->id) : route('sideBanner.store')); ?>"
        method="POST"
        enctype="multipart/form-data"
        class="px-4 py-3 bg-white rounded-lg shadow-md"
      >
        <?php echo csrf_field(); ?>
        <?php if(isset($sideBanner)): ?>
          <?php echo method_field('PUT'); ?> <!-- for update -->
        <?php endif; ?>

        <label class="inline-flex items-center mt-3">
          <input type="hidden" name="home" value="0">
          <input
            type="checkbox"
            name="home"
            value="1"
            class="form-checkbox h-5 w-5 text-green-600"
            <?php if(isset($sideBanner) && $sideBanner->home): ?> checked <?php endif; ?>
          >
          <span class="ml-2 text-sm text-gray-700 font-semibold">Display on Home?</span>
        </label>

        
        <label class="block text-sm mt-3">
          <span class="text-gray-700 font-semibold">Departement</span>
          <select name="id_departement" class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md">
            <option value="">-- Pilih Departemen --</option>
            <?php $__currentLoopData = $departements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($dept->id); ?>" <?php if(isset($sideBanner) && $sideBanner->id_departement == $dept->id): ?> selected <?php endif; ?>>
                <?php echo e($dept->name); ?>

              </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </label>

        
        <label class="block text-sm mt-3">
          <span class="text-gray-700 font-semibold">Title</span>
          <input
            name="title"
            type="text"
            class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md"
            value="<?php echo e(isset($sideBanner) ? $sideBanner->title : ''); ?>"
          />
        </label>

        
        <label class="block text-sm mt-3">
          <span class="text-gray-700 font-semibold">Description</span>
          <textarea
            name="description"
            id="description"
            class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md"
          ><?php echo e(isset($sideBanner) ? $sideBanner->description : ''); ?></textarea>
        </label>

        
        <label class="block text-sm mt-3">
          <span class="text-gray-700 font-semibold">YouTube Link</span>
          <input
            name="yt"
            type="text"
            class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md"
            value="<?php echo e(isset($sideBanner) ? $sideBanner->yt : ''); ?>"
          />
        </label>

        
        <label class="block text-sm mt-3">
          <span class="text-gray-700 font-semibold">Status</span>
          <select name="status" class="block w-full mt-1 text-sm border-gray-300 border-2 p-2 rounded-md">
            <option value="active" <?php if(isset($sideBanner) && $sideBanner->status == 'active'): ?> selected <?php endif; ?>>Active</option>
            <option value="nonactive" <?php if(isset($sideBanner) && $sideBanner->status == 'nonactive'): ?> selected <?php endif; ?>>Nonactive</option>
          </select>
        </label>

        
        <div class="mt-4">
          <?php if(isset($sideBanner) && $sideBanner->image1): ?>
            <div class="mt-2 mb-4">
              <img src="<?php echo e(asset('storage/' . $sideBanner->image1)); ?>" alt="Preview" class="w-1/2 h-auto rounded-md shadow">
            </div>
          <?php endif; ?>
          <label for="image1" class="block text-sm font-medium text-gray-700 mb-2">Upload Gambar 1</label>
          <label for="image1" class="relative flex flex-col items-center justify-center w-1/2 h-44 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition">
            <div id="image1-default" class="flex flex-col items-center justify-center pt-5 pb-6">
              <svg aria-hidden="true" class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16v-4m0 0l-3 3m3-3l3 3m0-6a4 4 0 014 4v1h2a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 012-2h2v-1a4 4 0 014-4z"/>
              </svg>
              <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Drag and drop</span> or click to upload</p>
              <p class="text-xs text-gray-500">PNG, JPG, or GIF (Max 750KB)</p>
            </div>
            <img id="preview-image1" src="#" alt="Preview" class="absolute inset-0 w-full h-full object-cover rounded-lg hidden z-10" />
            <input id="image1" name="image1" type="file" class="hidden" accept="image/*" onchange="previewImage(event, 'preview-image1', 'image1-default')" />
          </label>
        </div>

        
        <div class="mt-4">
          <?php if(isset($sideBanner) && $sideBanner->image2): ?>
            <div class="mt-2 mb-4">
              <img src="<?php echo e(asset('storage/' . $sideBanner->image2)); ?>" alt="Preview" class="w-1/2 h-auto rounded-md shadow">
            </div>
          <?php endif; ?>
          <label for="image2" class="block text-sm font-medium text-gray-700 mb-2">Upload Gambar 2</label>
          <label for="image2" class="relative flex flex-col items-center justify-center w-1/2 h-44 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition">
            <div id="image2-default" class="flex flex-col items-center justify-center pt-5 pb-6">
              <svg aria-hidden="true" class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16v-4m0 0l-3 3m3-3l3 3m0-6a4 4 0 014 4v1h2a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 012-2h2v-1a4 4 0 014-4z"/>
              </svg>
              <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Drag and drop</span> or click to upload</p>
              <p class="text-xs text-gray-500">PNG, JPG, or GIF (Max 750KB)</p>
            </div>
            <img id="preview-image2" src="#" alt="Preview" class="absolute inset-0 w-full h-full object-cover rounded-lg hidden z-10" />
            <input id="image2" name="image2" type="file" class="hidden" accept="image/*" onchange="previewImage(event, 'preview-image2', 'image1-default')" />
          </label>
        </div>

        
        <button
          type="submit"
          class="block w-auto px-4 py-2 mt-6 text-sm font-medium text-white bg-primary rounded-lg hover:bg-gray-900 transition-colors"
        >
          <?php if(isset($sideBanner)): ?> Update <?php else: ?> Create <?php endif; ?>
        </button>
      </form>
    </div>
  </div>

  <script>
    function previewImage(event, previewId, defaultId) {
      const input = event.target;
      const preview = document.getElementById(previewId);
      const defaultContent = document.getElementById(defaultId);

      if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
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
<?php /**PATH C:\Project\pmb-unpas\MBS\sistem-mbs\resources\views/setting_menu/viewSideBanner.blade.php ENDPATH**/ ?>