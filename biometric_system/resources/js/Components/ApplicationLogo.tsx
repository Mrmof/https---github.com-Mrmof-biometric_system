import { SVGAttributes } from 'react';

export default function ApplicationLogo(props: SVGAttributes<SVGElement>) {
    return (
        <div className='size-20 bg-white rounded-full flex justify-center items-center'>
            <img src="/images/logo.jpg" alt="logo" className='h-[90%] w-[90%] rounded-full' />
        </div>
    );
}
