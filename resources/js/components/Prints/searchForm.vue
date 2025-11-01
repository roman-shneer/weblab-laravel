
import { useSelector, useDispatch } from 'react-redux';
import { setName,setDate} from './../features/searchSlice';
import axios from 'axios';
import { API_URL } from './env';

export default function SearchForm({ renderList }) { 
    const dispatch = useDispatch();
    const name = useSelector((state) => state.search.name);
    const date = useSelector((state) => state.search.date);
    const token = useSelector((state) => state.auth.token);
    function search() { 
        console.log('search',token, name, date);
        const params = {
            name: name,
            date: date
        };
        axios.get(`${API_URL}/lab/items/?format=json&name=${name}&date=${date}`,  {
            headers: {
                'Authorization': `Token ${token}`, // Include the token in the header
            }
        }).then((response) => {
            console.log("get Result searchForm", response);
            renderList(response.data);
        })
    }

    return <span className="search-form">
            <input type="text" placeholder="Name" onChange={(e) =>dispatch(setName(e.target.value))} value={name} />
            <input type="date" placeholder="Date" onChange={(e) =>dispatch(setDate(e.target.value))}  value={date} />
            <button onClick={search}>Search</button>
    </span>
}