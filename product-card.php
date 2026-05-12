<article class="group relative flex flex-col bg-brand-light hover:bg-white transition-colors duration-500 pb-4 h-full">
    <div class="relative aspect-[3/4] overflow-hidden bg-[#F2EEE7] cursor-pointer">
        <img 
            src="<?php echo $product['image']; ?>" 
            alt="<?php echo $product['name']; ?>" 
            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
        >

        <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-10">
            <?php if ($product['isBestSeller']): ?>
                <span class="bg-brand-dark text-white text-[9px] tracking-[0.2em] uppercase px-2.5 py-1">Más vendido</span>
            <?php endif; ?>
            
            <?php if (isset($product['compareAtPrice'])): ?>
                <?php 
                    $discount = round((($product['compareAtPrice'] - $product['price']) / $product['compareAtPrice']) * 100); 
                ?>
                <span class="bg-brand-gold text-white text-[9px] tracking-[0.2em] uppercase px-2.5 py-1">-<?php echo $discount; ?>%</span>
            <?php endif; ?>
        </div>

        <button 
            onclick="toggleWishlist(this)"
            class="absolute top-3 right-3 z-10 w-8 h-8 flex items-center justify-center bg-white/0 hover:bg-white/90 transition-all duration-200 opacity-0 group-hover:opacity-100 rounded-full"
        >
            <svg width="16" height="16" viewBox="0 0 16 16">
                <path d="M8 13.5C8 13.5 1.5 9.5 1.5 5.5C1.5 3.5 3 2 5 2C6.2 2 7.2 2.7 8 3.5C8.8 2.7 9.8 2 11 2C13 2 14.5 3.5 14.5 5.5C14.5 9.5 8 13.5 8 13.5Z" fill="none" stroke="#1C1A17" stroke-width="1" stroke-linejoin="round"/>
            </svg>
        </button>

        <div class="absolute bottom-0 left-0 right-0 transform translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out z-10">
            <button 
                onclick="addToCart(this, '<?php echo addslashes($product['name']); ?>')"
                class="w-full py-3.5 bg-brand-dark text-white text-xs tracking-[0.2em] uppercase font-medium hover:bg-brand-gold transition-colors duration-200"
            >
                Añadir al carrito
            </button>
        </div>
    </div>

    <div class="flex flex-col pt-4 px-2 flex-grow">
        <p class="text-brand-gold text-[10px] tracking-[0.25em] uppercase mb-1.5">
            <?php echo $product['category']; ?>
        </p>
        
        <h3 class="font-serif text-brand-dark text-base leading-snug mb-1 cursor-pointer hover:text-brand-gold transition-colors">
            <?php echo $product['name']; ?>
        </h3>
        
        <div class="flex items-center gap-3 mb-3 text-[10px] text-brand-muted tracking-wide">
            <span><?php echo $product['burnTime']; ?>h de llama</span>
            <span class="text-brand-border">·</span>
            <span><?php echo $product['weightGrams']; ?>g</span>
        </div>

        <div class="flex items-baseline gap-2.5 mt-auto">
            <span class="font-serif text-brand-dark text-lg">
                <?php echo formatPrice($product['price']); ?>
            </span>
            <?php if (isset($product['compareAtPrice'])): ?>
                <span class="text-brand-muted text-sm line-through">
                    <?php echo formatPrice($product['compareAtPrice']); ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</article>