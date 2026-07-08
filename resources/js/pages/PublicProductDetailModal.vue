<template>
  <v-dialog v-model="open" max-width="900" persistent>
    <v-card>
      <v-toolbar color="primary" dark>
        <v-toolbar-title>{{ product?.name || 'Product' }}</v-toolbar-title>
        <v-spacer />
        <v-btn icon dark variant="text" @click="close">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-toolbar>

      <v-card-text>
        <v-row>
          <v-col cols="12" md="5">
            <v-img
              :src="product?.productImages?.length ? `/product/${product.productImages[0].image}` : '/logo.jpg'"
              height="360"
              cover
            />
          </v-col>
          <v-col cols="12" md="7">
            <p class="text-caption text-primary mb-2">
              {{ product?.category?.name || '' }}
            </p>

            <div class="d-flex align-center ga-3 mb-3">
              <div class="text-h5 font-weight-bold text-primary">
                ${{ parseFloat(product?.price || 0).toFixed(2) }}
              </div>
              <div v-if="product?.original_price && Number(product.original_price) > 0" class="text-subtitle-2 text-medium-emphasis">
                <span class="text-decoration-line-through">
                  ${{ parseFloat(product.original_price).toFixed(2) }}
                </span>
              </div>
              <v-chip v-if="product?.discount && Number(product.discount) > 0" color="error" variant="flat">
                -{{ Number(product.discount).toFixed(0) }}%
              </v-chip>
            </div>

            <div class="text-body-1 text-medium-emphasis mb-4" v-if="product?.description">
              {{ product.description }}
            </div>

            <v-divider class="my-4" />

            <div class="d-flex align-center ga-2">
              <v-btn color="primary" variant="tonal" @click="onAddToCart" :disabled="!product">
                <v-icon start>mdi-cart-plus</v-icon>
                Add to cart
              </v-btn>
              <v-btn color="secondary" variant="outlined" @click="close">
                Close
              </v-btn>
            </div>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script setup>
import { computed, ref, watch } from 'vue'

const props = defineProps({
  modelValue: { type: Boolean, default: false },
  product: { type: Object, default: null },
})

const emit = defineEmits(['update:modelValue', 'addToCart'])

const open = ref(props.modelValue)

watch(
  () => props.modelValue,
  (v) => {
    open.value = v
  }
)

watch(open, (v) => {
  emit('update:modelValue', v)
})

const close = () => {
  open.value = false
}

const onAddToCart = () => {
  emit('addToCart', props.product)
}

const product = computed(() => props.product)
</script>

