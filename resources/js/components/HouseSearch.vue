<template>
  <div class="house-search">
    <el-form :model="searchForm" label-width="120px" @submit.prevent="search">
      <el-form-item label="Название">
        <el-input v-model="searchForm.name" placeholder="Введите название дома" clearable />
      </el-form-item>
      <el-form-item label="Спальни">
        <el-input-number v-model="searchForm.bedrooms" :min="0" :max="10" clearable />
      </el-form-item>
      <el-form-item label="Ванные комнаты">
        <el-input-number v-model="searchForm.bathrooms" :min="0" :max="10" clearable />
      </el-form-item>
      <el-form-item label="Этажи">
        <el-input-number v-model="searchForm.storeys" :min="0" :max="10" clearable />
      </el-form-item>
      <el-form-item label="Гаражи">
        <el-input-number v-model="searchForm.garages" :min="0" :max="10" clearable />
      </el-form-item>
      <el-form-item label="Цена">
        <el-slider v-model="priceRange" range :min="0" :max="1000000" :step="10000" @change="updatePrice" />
        <div>
          От: {{ searchForm.min_price }} До: {{ searchForm.max_price }}
        </div>
      </el-form-item>
      <el-form-item>
        <el-button type="primary" @click="search" :loading="loading">Поиск</el-button>
        <el-button @click="reset">Сбросить</el-button>
      </el-form-item>
    </el-form>

    <div v-if="loading" class="loading">
      <el-icon class="is-loading">
        <Loading />
      </el-icon>
      Загрузка...
    </div>

    <div v-else>
      <div v-if="houses.length === 0" class="no-results">
        Результатов не найдено.
      </div>
      <el-table v-else :data="houses" style="width: 100%">
        <el-table-column prop="name" label="Название" />
        <el-table-column prop="price" label="Цена" />
        <el-table-column prop="bedrooms" label="Спальни" />
        <el-table-column prop="bathrooms" label="Ванные" />
        <el-table-column prop="storeys" label="Этажи" />
        <el-table-column prop="garages" label="Гаражи" />
      </el-table>
      <div class="total">Найдено: {{ total }} домов</div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'
import { ElMessage } from 'element-plus'
import { Loading } from '@element-plus/icons-vue'

const searchForm = reactive({
  name: '',
  bedrooms: null,
  bathrooms: null,
  storeys: null,
  garages: null,
  min_price: 0,
  max_price: 1000000,
})

const priceRange = ref([0, 1000000])
const houses = ref([])
const loading = ref(false)
const total = ref(0)

const updatePrice = (value) => {
  searchForm.min_price = value[0]
  searchForm.max_price = value[1]
}

const searchHouses = async () => {
    isLoading.value = true;
    
    try {
        const response = await axios.get('/api/houses/search', {
            params: {
                name: searchParams.name,
                bedrooms: searchParams.bedrooms,
                bathrooms: searchParams.bathrooms,
                storeys: searchParams.storeys,
                garages: searchParams.garages,
                min_price: searchParams.min_price,
                max_price: searchParams.max_price
            }
        });
        
        houses.value = response.data.data;
        total.value = response.data.meta.total;
    } catch (error) {
        console.error('Search error:', error);
    } finally {
        isLoading.value = false;
    }
};

const reset = () => {
  searchForm.name = ''
  searchForm.bedrooms = null
  searchForm.bathrooms = null
  searchForm.storeys = null
  searchForm.garages = null
  searchForm.min_price = 0
  searchForm.max_price = 1000000
  priceRange.value = [0, 1000000]
  houses.value = []
  total.value = 0
}

onMounted(() => {
  search()
})
</script>

<style scoped>
.house-search {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.loading {
  text-align: center;
  padding: 40px;
}

.no-results {
  text-align: center;
  padding: 40px;
  color: #999;
}

.total {
  margin-top: 20px;
  font-weight: bold;
}
</style>